<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>

<body style="background:#f4f6f9;">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark shadow">
    <div class="container">
        <span class="navbar-brand mb-0 h1">User Management System</span>
    </div>
</nav>

<div class="container mt-4">

<div class="card shadow p-4">

    <!-- Search -->
    <form action="/search" method="GET" class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Search by Email">
        <button class="btn btn-primary"><i class="bi bi-search"></i></button>
    </form>

    <!-- Add -->
    <a href="/create" class="btn btn-success mb-3">
        <i class="bi bi-person-plus"></i> Add New User
    </a>

    <!-- Table -->
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>CNIC</th>
                <th>Phone</th>
                <th>Comments</th>
                <th>Photo</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
        @foreach($users as $u)
        <tr>
            <td>{{$u->name}}</td>
            <td>{{$u->email}}</td>
            <td>{{$u->cnic}}</td>
            <td>{{$u->telephone}}</td>
            <td>{{$u->comments}}</td>

            <td>
                @if($u->photo)
                <img src="{{asset('uploads/'.$u->photo)}}" width="50" class="rounded-circle border">
                @endif
            </td>

            <td>
                <a href="/edit/{{$u->id}}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil"></i>
                </a>

                <button class="btn btn-danger btn-sm" onclick="confirmDelete({{$u->id}})">
                    <i class="bi bi-trash"></i>
                </button>

                <form id="delete-form-{{$u->id}}" action="/delete/{{$u->id}}" method="POST" style="display:none;">
                    @csrf
                </form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>

</div>
</div>

<!-- SweetAlert Delete -->
<script>
function confirmDelete(id){
    Swal.fire({
        title: 'Are you sure?',
        text: "This user will be deleted!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-'+id).submit();
        }
    })
}
</script>

</body>
</html>