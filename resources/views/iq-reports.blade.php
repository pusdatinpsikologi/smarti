<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title>IQ Reports</title>
    </head>
    <body>
        @foreach ($data as $value)
            <p>{{ $value->name }}</p>
            <p>{{ $value->email }}</p>
        @endforeach
    </body>
</html>
