# Notes project: database setup with Docker

The app expects MySQL on `127.0.0.1:3306`, a database called `demo`, and user `root` with an empty password (see `config.php` and `Database.php`).

## 1. Start MySQL

Run once:

```
docker run --name notes-db -e MYSQL_ALLOW_EMPTY_PASSWORD=yes -e MYSQL_DATABASE=demo -p 127.0.0.1:3306:3306 -v notes-db-data:/var/lib/mysql -d mysql:8.4
```

| Part | Meaning |
|---|---|
| `--name notes-db` | name of the container |
| `MYSQL_ALLOW_EMPTY_PASSWORD=yes` | `root` has no password. Local learning only |
| `MYSQL_DATABASE=demo` | creates the `demo` database on first start |
| `-p 127.0.0.1:3306:3306` | reachable from this computer only, not from the network |
| `-v notes-db-data:/var/lib/mysql` | keeps the data if the container is removed |

Later, use `docker start notes-db` and `docker stop notes-db`.

If port 3306 is already taken, stop the other MySQL first.

## 2. Open the MySQL shell

The first start takes a little while. If the connection is refused, wait and try again.

```
docker exec -it notes-db mysql -u root demo
```

## 3. Create the tables and sample data

Paste into the shell:

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

CREATE TABLE notes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  body TEXT NOT NULL,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

INSERT INTO users (id, name, email) VALUES
  (1, 'John', 'john@example.com'),
  (2, 'Jane', 'jane@example.com');

INSERT INTO notes (user_id, body) VALUES
  (1, 'My first note'),
  (1, 'Buy milk'),
  (2, 'Learn PHP arrays'),
  (2, 'Call the dentist');
```

Type `exit` to leave the shell.

## 4. Run the app

PHP needs the `pdo_mysql` extension. From the `2.notes-project` folder:

```
php -S localhost:8000
```

Open <http://localhost:8000/notes>. You should see John's two notes.

## SQL basics

```sql
select * from notes where user_id = 1;                       -- read
insert into notes (user_id, body) values (1, 'Gym at 7');    -- create
update notes set body = 'Gym at 8' where id = 6;             -- change
delete from notes where id = 6;                              -- remove
```

**Warning:** `update` or `delete` without `where` changes every row, with no undo. Write the `where` first, or run a `select` with the same `where` to see which rows you will touch.

Join notes to their owners:

```sql
select notes.body, users.name
from notes
join users on users.id = notes.user_id
where notes.user_id = 1;
```

Learn in this order:

1. `select`, `insert`, `update`, `delete`, with `where`
2. `order by` and `limit` (sort, take the first few)
3. `join`
4. `count` and `group by` (notes per user)

Practice: list John's notes, newest first. Hint: `order by` on `id`, and one word for "descending".
