import sqlite3

conn = sqlite3.connect('database/database.sqlite')
rows = conn.execute("SELECT id, name, email FROM users WHERE email LIKE '%kamila%' OR email LIKE '%tazkia%' OR email = 'kamilawardah676@gmail.com'").fetchall()

print("User matching kamila:")
for r in rows:
    print(r)

all_rows = conn.execute("SELECT id, name, email FROM users").fetchall()
print("All Users:")
for r in all_rows:
    print(r)
