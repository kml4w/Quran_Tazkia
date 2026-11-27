import sqlite3, uuid, datetime

conn = sqlite3.connect('database/database.sqlite')
hash_pass = "$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi" # 'password'
now = datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S")

emails = ["kamilawardah676@gmail.com", "kamilawardah@gmail.com", "test@example.com"]

for email in emails:
    conn.execute("DELETE FROM users WHERE email = ?", (email,))
    user_id = str(uuid.uuid4())
    conn.execute("""
        INSERT INTO users (id, name, email, password, xp, streak, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    """, (user_id, "Kamila Wardah" if "kamila" in email else "Test User", email, hash_pass, 350, 7, now, now))

conn.commit()

print("Users successfully synced in Database:")
rows = conn.execute("SELECT id, name, email, xp, streak FROM users").fetchall()
for r in rows:
    print(r)
