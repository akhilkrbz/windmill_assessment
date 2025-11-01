## Note: I done the assessment using Laravel framework. I have some basic experience in Yii2 framework, so I started from scatch using Laravel framework.


- **Refactored module** (drop-in replacement) : I used laravel eloquent models and relations to do the query.
- **New migration(s)** with idempotent checks. : Migration files created with proper foreign keys.
- **Console command** for trial conversion : Laravel console command used for process expired trial subscriptions.
- **Queue config** + **job class** for email sending : Laravel jobs for email sending. Queue stored in database table.
- **README** with:
  - Architecture decisions.

    - I didn't focused much on frontend design. I implemented some basic CSS only.
    - Copy the zip file to local xampp
    - Using Composer install dependencies
    - Create database and do migration: php artisan migrate --seed (Will create a test user with password = 'password')
    - Add some test data to database: like plan
    - run commands: php artisan optimize, php artisan serve, php artisan queue:work
    - access the url: localhost:8000
    - Login to account (Owner / Admin)
    - Owner can cancel their subscriptions, Admin can view

  - Performance before/after.
  - Security changes and RBAC roles/permissions. : 

        - I used simple role based authorization (Owner and Admin) and auth middleware
        - 
- **Tests** covering:
  - Trial conversion : Laravel console command used for process expired trial subscriptions.
  - Owner access check. : 
    - Getting role from user table and check after login. 
    - We can use Spatie Laravel Permission Package also for RBAC if needed. Here I used a simple approach.
  - N+1 fix (assert query count using Yii profiler or functional test).
   - Used eloquent ralations for querying.