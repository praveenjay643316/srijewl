@extends('layouts.admin')

@section('content')
<div class="card">
    <h5 class="card-header pb-0 text-md-start text-center">Types</h5>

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
                <input type="text" id="searchBox" class="form-control d-inline w-50" placeholder="Search Types...">
                <a href="{{ route('types.create') }}" class="btn btn-primary ms-2">Add Type</a>
            </div>
        </div>

        <div class="table-responsive card-datatable text-nowrap">
            <table class="datatables-ajax table table-bordered" id="typesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-sort="name" class="sortable">Name</th>
                        <th data-sort="description" class="sortable">Description</th>
                        <th data-sort="created_at" class="sortable">Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-between">
            <div><span id="entryCount"></span></div>
            <div id="pagination" class="btn-group"></div>
        </div>
    </div>
</div>

{{-- Styles --}}
<style>
.sortable { cursor: pointer; }
.sortable::after { content: ' ⇅'; font-size: 12px; }
.icon-btn { border: none; background: transparent; padding: 2px 6px; cursor: pointer; }
.icon-btn i { font-size: 16px; }
</style>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- Scripts --}}
<script>
let allTypes = @json($types);
let filteredTypes = [...allTypes];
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
        filteredTypes.sort((a, b) => {
            const valA = a[sortColumn] ?? '';
            const valB = b[sortColumn] ?? '';
            if (typeof valA === 'string') return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
            return sortDirection === 'asc' ? valA - valB : valB - valA;
        });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredTypes.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((type, index) => {
        tableBody += `
        <tr>
            <td>${start + index + 1}</td>
            <td>${type.name}</td>
            <td>${type.description ?? '-'}</td>
            <td>${formatDate(type.created_at)}</td>
            <td>
                <a href="/types/${type.id}/edit" class="icon-btn text-warning" title="Edit"><i class="bx bx-edit"></i></a>
                <form action="/types/${type.id}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn text-danger" title="Delete" onclick="return confirm('Delete this type?')">
                        <i class="bx bx-trash"></i>
                    </button>
                </form>
            </td>
        </tr>`;
    });

    document.querySelector('#typesTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText = `Showing ${start + 1} to ${start + paginated.length} of ${filteredTypes.length} entries`;
    renderPagination();
}

function renderPagination() {
    const totalPages = Math.ceil(filteredTypes.length / perPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `<button class="btn btn-sm ${i===currentPage?'btn-primary':'btn-outline-primary'}" onclick="goToPage(${i})">${i}</button>`;
    }
}

function goToPage(page) { currentPage = page; renderTable(); }

function filterTypes(searchTerm) {
    filteredTypes = allTypes.filter(t => t.name.toLowerCase().includes(searchTerm.toLowerCase()));
    currentPage = 1;
    renderTable();
}

document.addEventListener('DOMContentLoaded', () => {
    renderTable();
    document.getElementById('searchBox').addEventListener('input', e => filterTypes(e.target.value));
    document.getElementById('entriesPerPage').addEventListener('change', e => { perPage = parseInt(e.target.value); currentPage = 1; renderTable(); });
    document.querySelectorAll('th.sortable').forEach(th => {
        th.addEventListener('click', function() {
            const column = this.getAttribute('data-sort');
            if(sortColumn===column) sortDirection = sortDirection==='asc'?'desc':'asc';
            else { sortColumn = column; sortDirection = 'asc'; }
            renderTable();
        });
    });
});
</script>
@endsection
