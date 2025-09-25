<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
    <div class="sidebar">
        @switch(Auth::user()->role)
            @case('admin')
                @include('layouts.appAdmin')
                @break
            @case('pembuat')
                @include('layouts.appPembuat')
                @break
            @case('pemeriksa')
                @include('layouts.appPemeriksa')
                @break
            @case('penandatangan')
                @include('layouts.appPenandatangan')
                @break
        @endswitch
    </div>
</body>
</html>
