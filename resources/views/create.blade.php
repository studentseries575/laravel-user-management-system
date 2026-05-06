<!DOCTYPE html>
<html>
<head>
<title>Add User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

<div class="card shadow p-4">
<h3>Add User</h3>

<form action="/store" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="name" class="form-control mb-3" placeholder="Name" required>
<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
<input type="text" name="cnic" class="form-control mb-3" placeholder="CNIC" required>
<input type="text" name="telephone" class="form-control mb-3" placeholder="Phone" required>

<textarea name="comments" class="form-control mb-3" placeholder="Comments"></textarea>

<input type="file" name="photo" class="form-control mb-3">

<button class="btn btn-primary">Save</button>
<a href="/" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

</body>
</html>