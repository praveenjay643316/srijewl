@extends('layouts.admin')

@section('content')
<div class="card">
    <h5 class="card-header pb-0 text-md-start text-center">Users</h5>

    <div class="card-body">
        <div class="row mb-3 justify-content-between">
            <div class="col-md-6">
                <label>Show
                    <select id="entriesPerPage" class="form-select d-inline w-auto mx-2">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                    </select>
                    entries
                </label>
            </div>
            <div class="col-md-6 text-end">
                <input type="text" id="searchBox" class="form-control d-inline w-50" placeholder="Search Users...">
                <a href="{{ route('users.create') }}" class="btn btn-primary ms-2">Create New User</a>
            </div>
        </div>

        <div class="table-responsive card-datatable text-nowrap">
            <table class="datatables-ajax table table-bordered" id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-sort="name" class="sortable">Name</th>
                        <th data-sort="email" class="sortable">Email</th>
                        <th>Roles</th>
                        <th data-sort="created_at" class="sortable">Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Populated by JS -->
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <div><span id="entryCount"></span></div>
            <div id="pagination" class="btn-group"></div>
        </div>
    </div>
</div>

<!-- Include Boxicons for icon buttons -->
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
.sortable { cursor: pointer; }
.sortable::after { content: ' ⇅'; font-size: 12px; }
.icon-btn { 
    border: none; 
    background: transparent; 
    padding: 2px 6px; 
    cursor: pointer; 
}
.icon-btn i { font-size: 16px; }
</style>

<script>
let allUsers = [];
let filteredUsers = [];
let currentPage = 1;
let perPage = 10;
let sortColumn = null;
let sortDirection = 'asc';

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: '2-digit', hour: 'numeric', minute: '2-digit', hour12: true };
    return new Date(dateString).toLocaleString('en-US', options);
}

function renderTable() {
    if (sortColumn) {
        filteredUsers.sort((a, b) => {
            const valA = a[sortColumn] ?? '';
            const valB = b[sortColumn] ?? '';
            if (typeof valA === 'string') return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
            return sortDirection === 'asc' ? valA - valB : valB - valA;
        });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredUsers.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((user, index) => {
        const roles = user.roles.map(r => `<span class="badge bg-secondary">${r.name}</span>`).join(' ');
        tableBody += `
            <tr>
                <td>${start + index + 1}</td>
                <td>${user.name}</td>
                <td>${user.email}</td>
                <td>${roles}</td>
                <td>${formatDate(user.created_at)}</td>
                <td>
                    <a href="/users/${user.id}/edit" class="icon-btn text-warning" title="Edit"><i class="bx bx-edit"></i></a>
                    <button class="icon-btn text-danger" title="Delete" onclick="deleteUser(${user.id})"><i class="bx bx-trash"></i></button>
                    <a href="/users/${user.id}" class="icon-btn text-info" title="Show"><i class="bx bx-show"></i></a>
                </td>
            </tr>`;
    });

    document.querySelector('#usersTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText = `Showing ${start + 1} to ${start + paginated.length} of ${filteredUsers.length} entries`;
    renderPagination();
}

function renderPagination() {
    const totalPages = Math.ceil(filteredUsers.length / perPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `<button class="btn btn-sm ${i===currentPage ? 'btn-primary' : 'btn-outline-primary'}" onclick="goToPage(${i})">${i}</button>`;
    }
}

function goToPage(page) {
    currentPage = page;
    renderTable();
}

function filterUsers(searchTerm) {
    filteredUsers = allUsers.filter(u =>
        u.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
        u.email.toLowerCase().includes(searchTerm.toLowerCase())
    );
    currentPage = 1;
    renderTable();
}

function fetchUsers() {
    fetch('{{ route('users.data') }}')
        .then(res => res.json())
        .then(res => {
            allUsers = res.data;
            filteredUsers = [...allUsers];
            renderTable();
        })
        .catch(err => {
            console.error(err);
            alert('Error loading users.');
        });
}

function deleteUser(id) {
    if (confirm('Are you sure you want to delete this user?')) {
        fetch(`/users/${id}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        })
        .then(res => res.json())
        .then(res => {
            if(res.success) fetchUsers();
            else alert('Failed to delete user.');
        });
    }
}

document.addEventListener('DOMContentLoaded', () => {
    fetchUsers();

    document.getElementById('searchBox').addEventListener('input', e => filterUsers(e.target.value));
    document.getElementById('entriesPerPage').addEventListener('change', e => {
        perPage = parseInt(e.target.value); currentPage = 1; renderTable();
    });

    document.querySelectorAll('th.sortable').forEach(th => {
        th.addEventListener('click', function() {
            const column = this.getAttribute('data-sort');
            if (sortColumn === column) sortDirection = sortDirection==='asc'?'desc':'asc';
            else { sortColumn = column; sortDirection = 'asc'; }
            renderTable();
        });
    });
});
</script>
@endsection
