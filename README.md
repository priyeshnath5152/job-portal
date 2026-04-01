About Project 
    - User fills form in Postman / frontend
    - Laravel saves user in DB
    - Laravel gives token (Sanctum)
    - Laravel says: “New user registered!” → this is Event
    - A listener hears that event: “Okay, I will send welcome email”
    - But instead of sending immediately, it puts the task in a queue
    - Queue worker picks it from DB
    - Worker sends email in background


Run project - open 2 terminal

    First terminal
    - php artisan queue:work -v

    Second terminal
    - php artisan serve

Open postman
http://127.0.0.1:8000/api/register

http://127.0.0.1:8000/api/login

http://127.0.0.1:8000/api/logout


