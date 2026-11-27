import sqlite3, uuid, datetime

conn = sqlite3.connect('database/database.sqlite')
user_id = str(uuid.uuid4())
hash_pass = "$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi" # 'password'
now = datetime.datetime.now().strftime("%Y-%m-%d %H:%M:%S")

# Insert or update Kamila Wardah
conn.execute("""
    INSERT OR REPLACE INTO users (id, name, email, password, xp, streak, created_at, updated_at)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
""", (user_id, "Kamila Wardah", "kamilawardah676@gmail.com", hash_pass, 350, 7, now, now))

conn.commit()

print("User Kamila Wardah successfully registered/updated in database:")
row = conn.execute("SELECT id, name, email, xp, streak FROM users WHERE email = 'kamilawardah676@gmail.com'").fetchone()
print(row)
