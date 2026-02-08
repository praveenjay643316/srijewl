@extends('layouts.admin')

@section('content')
<div class="card">
    <h5 class="card-header pb-0 text-md-start text-center">Products</h5>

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
                <input type="text" id="searchBox" class="form-control d-inline w-50" placeholder="Search Products...">
                <a href="{{ route('products.create') }}" class="btn btn-primary ms-2">Add Product</a>
            </div>
        </div>

        <div class="table-responsive card-datatable text-nowrap">
            <table class="datatables-ajax table table-bordered" id="productsTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-sort="name" class="sortable">Name</th>
                        <th data-sort="price" class="sortable">Price</th>
                        <th data-sort="weight" class="sortable">Weight (g)</th>
                        <th>Image</th>
                        <th>Subcategory</th>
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
let allProducts = @json($products);
let filteredProducts = [...allProducts];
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
        filteredProducts.sort((a, b) => {
            let valA = a[sortColumn] ?? '';
            let valB = b[sortColumn] ?? '';
            if(sortColumn === 'type') {
                valA = a.type?.name ?? '';
                valB = b.type?.name ?? '';
            }
            if (typeof valA === 'string') return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
            return sortDirection === 'asc' ? valA - valB : valB - valA;
        });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredProducts.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((product, index) => {
        const imageTag = product.image ? `<img src="/${product.image}" width="50">` : '<span class="text-muted">No image</span>';
        const subcategoryName = product.subcategory?.name ?? '-';
        const typeName = product.type?.name ?? '-';

        tableBody += `
        <tr>
            <td>${start + index + 1}</td>
            <td>${product.name}</td>
            <td>₹${parseFloat(product.price).toFixed(2)}</td>
            <td>${product.weight ?? '-'}</td>
            <td>${imageTag}</td>
            <td>${subcategoryName}</td>
            <td>${formatDate(product.created_at)}</td>
            <td>
                <a href="/products/${product.id}/edit" class="icon-btn text-warning" title="Edit"><i class="bx bx-edit"></i></a>
                <form action="/products/${product.id}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="icon-btn text-danger" title="Delete" onclick="return confirm('Delete this product?')">
                        <i class="bx bx-trash"></i>
                    </button>
                </form>
                <a href="/products/${product.id}" class="icon-btn text-info" title="Show"><i class="bx bx-show"></i></a>
            </td>
        </tr>`;
    });

    document.querySelector('#productsTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText = `Showing ${start + 1} to ${start + paginated.length} of ${filteredProducts.length} entries`;
    renderPagination();
}

function renderPagination() {
    const totalPages = Math.ceil(filteredProducts.length / perPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
        pagination.innerHTML += `<button class="btn btn-sm ${i===currentPage?'btn-primary':'btn-outline-primary'}" onclick="goToPage(${i})">${i}</button>`;
    }
}

function goToPage(page) { currentPage = page; renderTable(); }

function filterProducts(searchTerm) {
    filteredProducts = allProducts.filter(p => p.name.toLowerCase().includes(searchTerm.toLowerCase()));
    currentPage = 1;
    renderTable();
}

document.addEventListener('DOMContentLoaded', () => {
    renderTable();
    document.getElementById('searchBox').addEventListener('input', e => filterProducts(e.target.value));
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
