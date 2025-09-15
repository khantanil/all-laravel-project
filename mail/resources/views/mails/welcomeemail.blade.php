<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $mailSubject}}</title>
</head>
<body>
    <h2>{{ $mailSubject}}</h2>
    <p>{{ $mailMessage}}</p>
    <p>Product: {{ $mailProduct['name'] }}</p>
    
    <p>Price: ${{ $mailProduct['price'] }}</p>
</body>
</html>