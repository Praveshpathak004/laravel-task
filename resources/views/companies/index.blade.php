<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Your Companies</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="#">Company Manager</a>
    <div>
      <a href="{{ route('companies.create') }}" class="btn btn-primary">+ Add Company</a>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="mb-3">Your Companies</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
      <div class="card-body p-0">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Address</th>
                    <th>Industry</th>
                    <th style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                    <tr>
                        <td>{{ $company->name }} @if($company->id == auth()->user()->active_company_id) <span class="badge bg-success">Active</span> @endif</td>
                        <td>{{ $company->address }}</td>
                        <td>{{ $company->industry }}</td>
                        <td>
                            <a href="{{ route('companies.edit', $company) }}" class="btn btn-sm btn-warning">Edit</a>
                            @if($company->id != auth()->user()->active_company_id)
                                <form action="{{ route('companies.switch', $company) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    <button class="btn btn-sm btn-info">Set Active</button>
                                </form>
                            @endif
                            <form action="{{ route('companies.destroy', $company) }}" method="POST" style="display:inline-block;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this company?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">No companies yet.</td></tr>
                @endforelse
            </tbody>
        </table>
      </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
