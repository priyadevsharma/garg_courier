<!DOCTYPE html>
<html>
<head>
    <title>Contact Email</title>
</head>
<body>
    <h3>You have new contact request. Please check the details below : </h3>
    <p>Name: {{ $details['name'] }}</p>
   <p> Email: {{ $details['email'] }}</p>
   <p> Phone: {{ $details['phone'] }}</p>
    <p>Message: {{ $details['message'] }} </p>
</body>
</html>