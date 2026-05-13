<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title','Admin Blog')</title>



    {{-- Bootstrap 4 --}}
    <link rel="stylesheet"
          href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Summernote --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.css">

    <style>
        body { background: #f9fafb; }
        #main-content {
            margin-left: 0 !important;
            width: 100% !important;
            padding: 20px;
        }
		#sidebar ul li a {
			text-decoration: none !IMPORTANT;
			color: rgb(17 24 39 / var(--tw-text-opacity, 1));
			font-size: 0.8rem !important;
		}
    </style>
</head>

<body>

@include('template.admin.header')
@include('template.admin.sidebar')
    {{-- Admin metadata --}}
    @include('template.admin.metadata')

{{-- FULL WIDTH --}}
<div id="main-content">
    @yield('main')
</div>

{{-- jQuery (IMPORTANT – first) --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

{{-- Popper --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"></script>

{{-- Bootstrap --}}
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

{{-- Summernote --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.18/summernote-bs4.min.js"></script>

@yield('js')

</body>
</html>
