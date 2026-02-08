@extends('layouts.admin')

@section('content')
<div class="card">
  <h5 class="card-header pb-0 text-md-start text-center">Metal Prices</h5>

  <div class="card-body">
    <div class="row mb-3">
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
        <input type="text" id="searchBox" class="form-control d-inline w-50" placeholder="Search...">
        <a href="{{ route('metals.create') }}" class="btn btn-primary ms-2">+ Add Metal Price</a>
      </div>
    </div>

    <div class="table-responsive card-datatable text-nowrap">
      <table class="datatables-ajax table table-bordered" id="metalPriceTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Metal Name</th>
            <th>Price (₹ / gram)</th>
            <th>Date</th>
            <th>Updated At</th>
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

<!-- ✅ EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Metal Price</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="editForm">
          @csrf
          @method('PUT')
          <input type="hidden" id="editId">

          <div class="mb-3">
            <label class="form-label">Metal Name</label>
            <input type="text" id="editMetalName" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Price (₹ / gram)</label>
            <input type="number" step="0.01" id="editPrice" class="form-control" required>
          </div>

          <div class="text-end">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Update</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
  .sortable { cursor: pointer; }
  .sortable::after { content: ' ⇅'; font-size: 12px; }
</style>

<script>
  let allPrices = @json($metals);
  let filteredPrices = [...allPrices];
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
      filteredPrices.sort((a, b) => {
        const valA = a[sortColumn] ?? '';
        const valB = b[sortColumn] ?? '';
        if (typeof valA === 'string') return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
        return sortDirection === 'asc' ? valA - valB : valB - valA;
      });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredPrices.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((item, index) => {
      tableBody += `
        <tr>
          <td>${start + index + 1}</td>
          <td>${item.metal_name ?? ''}</td>
          <td>₹${item.price_per_gram}</td>
          <td>${formatDate(item.created_at ?? '-')}</td>
          <td>${formatDate(item.updated_at)}</td>
          <td>
            <button class="btn btn-sm btn-outline-primary" onclick="openEditModal(${item.id})">Edit</button>
          </td>
        </tr>`;
    });

    document.querySelector('#metalPriceTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText =
      `Showing ${start + 1} to ${start + paginated.length} of ${filteredPrices.length} entries`;
    renderPagination();
  }

  function renderPagination() {
    const totalPages = Math.ceil(filteredPrices.length / perPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML = '';
    for (let i = 1; i <= totalPages; i++) {
      pagination.innerHTML += `
        <button class="btn btn-sm ${i === currentPage ? 'btn-primary' : 'btn-outline-primary'}"
                onclick="goToPage(${i})">${i}</button>`;
    }
  }

  function goToPage(page) {
    currentPage = page;
    renderTable();
  }

  function filterPrices(searchTerm) {
    const lower = searchTerm.toLowerCase();
    filteredPrices = allPrices.filter(o =>
      (o.metal_name ?? '').toLowerCase().includes(lower)
    );
    currentPage = 1;
    renderTable();
  }

  function openEditModal(id) {
    const item = allPrices.find(x => x.id === id);
    if (!item) return;

    document.getElementById('editId').value = item.id;
    document.getElementById('editMetalName').value = item.metal_name;
    document.getElementById('editPrice').value = item.price_per_gram;

    const modal = new bootstrap.Modal(document.getElementById('editModal'));
    modal.show();
  }

  // ✅ AJAX Update
  document.getElementById('editForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const id = document.getElementById('editId').value;
    const metal_name = document.getElementById('editMetalName').value;
    const price_per_gram = document.getElementById('editPrice').value;

    fetch(`/metals/${id}`, {
      method: 'PUT',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      },
      body: JSON.stringify({ metal_name, price_per_gram })
    })
      .then(res => res.json())
      .then(data => {
          console.log(data)
        if (data.success) {
          const index = allPrices.findIndex(x => x.id == id);
          if (index !== -1) {
            allPrices[index].metal_name = metal_name;
            allPrices[index].price_per_gram = price_per_gram;
            allPrices[index].updated_at = new Date().toISOString();
          }
          renderTable();
          bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
        } else {
          alert('Update failed');
        }
      })
      .catch(() => alert('Error updating metal price.'));
  });

  document.addEventListener('DOMContentLoaded', () => {
    renderTable();

    document.getElementById('searchBox').addEventListener('input', function () {
      filterPrices(this.value);
    });

    document.getElementById('entriesPerPage').addEventListener('change', function () {
      perPage = parseInt(this.value);
      currentPage = 1;
      renderTable();
    });
  });
</script>
@endsection
