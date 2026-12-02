import struct
import zlib
import sys

def read_int(f):
    sign_b = f.read(1)
    if not sign_b:
        return None
    sign = sign_b[0]
    bs = f.read(4)
    if len(bs) < 4:
        return None
    val = struct.unpack('<I', bs)[0]
    return -val if sign else val

def read_str(f):
    length = read_int(f)
    if length is None or length < 0:
        return None
    if length == 0:
        return ''
    return f.read(length).decode('utf-8', errors='replace')

def convert(dump_path, out_sql_path):
    with open(dump_path, 'rb') as f:
        magic = f.read(5)
        if magic != b'PGDMP':
            raise ValueError("Not a PostgreSQL custom dump file")
        v_maj, v_min, v_rev = f.read(3)
        intsize, offsize, fmt = f.read(3)
        compression = f.read(1)[0]
        tm = [read_int(f) for _ in range(7)]
        dbname = read_str(f)
        remoteVer = read_str(f)
        pgdumpVer = read_str(f)
        tocCount = read_int(f)

        entries = []
        for i in range(tocCount):
            dumpId = read_int(f)
            hadDumper = read_int(f)
            tableoid = read_str(f)
            oid = read_str(f)
            tag = read_str(f)
            desc = read_str(f)
            section = read_int(f)
            defn = read_str(f)
            dropStmt = read_str(f)
            copyStmt = read_str(f)
            namespace = read_str(f)
            tablespace = read_str(f)
            tableam = read_str(f)
            relkind = read_int(f) if (v_maj > 1 or (v_maj == 1 and v_min >= 16)) else None
            owner = read_str(f)
            withOids = read_str(f)
            deps = []
            while True:
                d = read_str(f)
                if not d:
                    break
                deps.append(d)
            offsetFlg = f.read(1)[0]
            off_bytes = f.read(offsize)
            offset = struct.unpack('<Q', off_bytes)[0]
            entries.append({
                'dumpId': dumpId,
                'tag': tag,
                'desc': desc,
                'defn': defn,
                'dropStmt': dropStmt,
                'copyStmt': copyStmt,
                'namespace': namespace,
                'owner': owner,
                'section': section,
                'offsetFlg': offsetFlg,
                'offset': offset
            })

        data_by_id = {}
        while True:
            blkType = f.read(1)
            if not blkType:
                break
            blkType = blkType[0]
            dumpId = read_int(f)
            data_chunks = []
            while True:
                blkLen = read_int(f)
                if blkLen == 0:
                    break
                compressed = f.read(blkLen)
                if compression == 1:
                    data_chunks.append(zlib.decompress(compressed))
                else:
                    data_chunks.append(compressed)
            data_by_id[dumpId] = b''.join(data_chunks).decode('utf-8', errors='replace')

    with open(out_sql_path, 'w', encoding='utf-8') as out:
        out.write(f"-- Converted from PostgreSQL Custom Dump: {dump_path}\n")
        out.write(f"-- Original Database: {dbname}\n")
        out.write("SET statement_timeout = 0;\n")
        out.write("SET lock_timeout = 0;\n")
        out.write("SET client_encoding = 'UTF8';\n")
        out.write("SET standard_conforming_strings = on;\n")
        out.write("SET check_function_bodies = false;\n")
        out.write("SET xmloption = content;\n")
        out.write("SET client_min_messages = warning;\n")
        out.write("SET row_security = off;\n")
        out.write("SET search_path = public, pg_catalog;\n\n")

        for e in entries:
            desc = e['desc']
            tag = e['tag']
            defn = e['defn']
            copyStmt = e['copyStmt']
            dumpId = e['dumpId']
            owner = e['owner']
            namespace = e['namespace']

            # Skip DATABASE creation / drop statements
            if desc in ('DATABASE', 'DATABASE PROPERTIES'):
                continue
            if desc in ('ENCODING', 'STDSTRINGS', 'SEARCHPATH'):
                continue

            out.write(f"\n--\n-- Name: {tag}; Type: {desc}; DumpId: {dumpId}\n--\n\n")
            if defn:
                clean_defn = defn.strip()
                if not clean_defn.endswith(';'):
                    clean_defn += ';'
                out.write(f"{clean_defn}\n")

            if copyStmt:
                clean_copy = copyStmt.strip()
                if not clean_copy.endswith(';'):
                    clean_copy += ';'
                out.write(f"{clean_copy}\n")
                raw_data = data_by_id.get(dumpId, '').strip('\r\n')
                if raw_data:
                    # remove trailing \. if present in raw_data
                    lines = [l for l in raw_data.split('\n') if l.strip() != '\\.']
                    out.write('\n'.join(lines) + '\n')
                out.write('\\.\n')

    print(f"Successfully converted {dump_path} to {out_sql_path}")

if __name__ == '__main__':
    convert('db_bioskop', 'db_bioskop.sql')
