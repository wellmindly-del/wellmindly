
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="apple-touch-icon" sizes="180x180" href="{{asset('public/assets/img/mindly_logo.png')}}">
<link rel="icon" type="image/png" sizes="32x32" href="{{asset('public/assets/img/mindly_logo.png')}}">
<link rel="icon" type="image/png" sizes="16x16" href="{{asset('public/assets/img/mindly_logo.png')}}">
<link rel="icon" type="image/png" href="{{asset('public/assets/img/mindly_logo.png')}}">
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
	
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png"  href="{{ asset('public/' . (get_website_data('favicon', 'image')->data ?? 'noimage.png')) }}">
    <link href="{{ asset('public/assets/css/fstyle.css') }}" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">