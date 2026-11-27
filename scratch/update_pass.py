import sqlite3

conn = sqlite3.connect('database/database.sqlite')
# Set password hash for 'password'
hash_pass = "$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi"
conn.execute("UPDATE users SET password = ? WHERE email = ?", (hash_pass, "test@example.com"))
conn.commit()

rows = conn.execute("SELECT id, name, email FROM users").fetchall()
print("Data User di Database:")
for r in rows:
    print(f"Name: {r[1]} | Email: {r[2]} | Password: password")
