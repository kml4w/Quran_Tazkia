import sqlite3

conn = sqlite3.connect('database/database.sqlite')
tables = [r[0] for r in conn.execute("SELECT name FROM sqlite_master WHERE type='table'").fetchall()]
print("Tables in SQLite database:")
for t in tables:
    count = conn.execute(f"SELECT COUNT(*) FROM `{t}`").fetchone()[0]
    print(f" - {t}: {count} rows")
