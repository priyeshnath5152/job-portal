<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
</head>
<body>
    <h2>Welcome, {{ $user->name }}!</h2>
    <p>Thank you for registering on our Job Portal.</p>

    @if($user->role === 'employer')
        <p>You can now post jobs and manage applicants.</p>
    @else
        <p>You can now browse jobs and apply easily.</p>
    @endif

    <p>Thanks,<br>Job Portal Team</p>
</body>
</html>