## School Management System (LSMS)

### Installation
01. `git clone https://github.com/sanz/laravel-school-management-system.git`
02. `cd laravel-school-management-system`
03. `composer install`
04. `npm install`
05. `cp .env.example .env`
06. `php artisan key:generate`
07. `php artisan migrate`
08. `php artisan db:seed`
09. `php artisan serve`

### Docker installation

Docker 20.10+ with Compose is sufficient; no local PHP or Composer installation is needed.

```bash
docker compose up --build
```

Open `http://localhost:8000`.

The containers automatically create `.env`, generate the application key, run migrations, and seed the demo users on the first startup.

Stop the containers with `docker compose down`. Add `-v` to also delete the database:

```bash
docker compose down -v
```


### Credentials

To test application the database is seeding with users :

-   Admin : email = admin@demo.com, password = 12345678 and Role: Admin
-   Teacher : email = teacher@demo.com, password = 12345678 and Role: Teacher
-   Parent : email = parent@demo.com, password = 12345678 and Role: Parent
-   Student : email = student@demo.com, password = 12345678 and Role: Student

### Demo data

The database seeder also creates:

- 3 additional teachers
- 3 additional parents
- 9 additional students
- 3 grades
- 5 subjects
- 15 grade-subject assignments
- 100 attendance records

Additional demo accounts use the password `12345678`. Examples:

- Teacher: `amina.hassan@demo.com`
- Teacher: `james.mwangi@demo.com`
- Parent: `peter.otieno@demo.com`
- Parent: `mary.kamau@demo.com`
- Student: `liam.otieno@demo.com`
- Student: `sophia.mutua@demo.com`
