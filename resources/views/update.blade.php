<!DOCTYPE html>
<html>
<head>
<title>update User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

<div class="card shadow p-4">
<h3>update User</h3>

<form action="/update/{{$user->id}}" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="name" value="{{$user->name}}" class="form-control mb-3">
<input type="email" name="email" value="{{$user->email}}" class="form-control mb-3">
<input type="text" name="cnic" value="{{$user->cnic}}" class="form-control mb-3">
<input type="text" name="telephone" value="{{$user->telephone}}" class="form-control mb-3">

<textarea name="comments" class="form-control mb-3">{{$user->comments}}</textarea>

<input type="file" name="photo" class="form-control mb-3">

<button class="btn btn-primary">Update</button>
<a href="/" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

</body>
</html>