@extends('layouts.admin')

@section('content')
<div class="card">
  <h5 class="card-header pb-0 text-md-start text-center">Repairs</h5>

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
      </div>
    </div>

    <div class="table-responsive card-datatable text-nowrap">
      <table class="datatables-ajax table table-bordered" id="repairTable">
        <thead>
          <tr>
            <th>#</th>
            <th data-sort="name" class="sortable">Name</th>
            <th data-sort="phone" class="sortable">Phone</th>
            <th data-sort="gram" class="sortable">Gram</th>
            <th data-sort="other_info" class="sortable">Other Info</th>
            <th data-sort="status" class="sortable">Status</th>
            <th data-sort="created_at" class="sortable">Created</th>
          </tr>
        </thead>
        <tbody>
          <!-- Dynamic rows injected by JS -->
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-between">
      <div><span id="entryCount"></span></div>
      <div id="pagination" class="btn-group"></div>
    </div>
  </div>
</div>

<style>
  .sortable {
    cursor: pointer;
  }
  .sortable::after {
    content: ' ⇅';
    font-size: 12px;
  }
  .badge {
    font-size: 0.75rem;
  }
</style>

<script>
  let allRepairs = @json($repairs);
  let filteredRepairs = [...allRepairs];
  let currentPage = 1;
  let perPage = 10;
  let sortColumn = null;
  let sortDirection = 'asc';

  function formatDate(dateString) {
    const options = {
      year: 'numeric',
      month: 'short',
      day: '2-digit',
      hour: 'numeric',
      minute: '2-digit',
      hour12: true
    };
    return new Date(dateString).toLocaleString('en-US', options);
  }

  function renderTable() {
    if (sortColumn) {
      filteredRepairs.sort((a, b) => {
        const valA = a[sortColumn] ?? '';
        const valB = b[sortColumn] ?? '';
        if (typeof valA === 'string') {
          return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
        }
        return sortDirection === 'asc' ? valA - valB : valB - valA;
      });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredRepairs.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((repair, index) => {
      const statusClass =
        repair.status === 'completed' ? 'success' :
        repair.status === 'cancelled' ? 'danger' : 'warning';

      tableBody += `
        <tr>
          <td>${start + index + 1}</td>
          <td>${repair.name ?? ''}</td>
          <td>${repair.phone ?? ''}</td>
          <td>${repair.gram ?? ''}</td>
          <td>${repair.other_info ?? ''}</td>
          <td><span class="badge bg-${statusClass}">${repair.status ? repair.status.charAt(0).toUpperCase() + repair.status.slice(1) : ''}</span></td>
          <td>${formatDate(repair.created_at)}</td>
        </tr>`;
    });

    document.querySelector('#repairTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText =
      `Showing ${start + 1} to ${start + paginated.length} of ${filteredRepairs.length} entries`;
    renderPagination();
  }

  function renderPagination() {
    const totalPages = Math.ceil(filteredRepairs.length / perPage);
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

  function filterRepairs(searchTerm) {
    const lower = searchTerm.toLowerCase();
    filteredRepairs = allRepairs.filter(r =>
      (r.name ?? '').toLowerCase().includes(lower) ||
      (r.phone ?? '').toLowerCase().includes(lower) ||
      (r.gram ?? '').toLowerCase().includes(lower) ||
      (r.status ?? '').toLowerCase().includes(lower)
    );
    currentPage = 1;
    renderTable();
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderTable();

    document.getElementById('searchBox').addEventListener('input', function () {
      filterRepairs(this.value);
    });

    document.getElementById('entriesPerPage').addEventListener('change', function () {
      perPage = parseInt(this.value);
      currentPage = 1;
      renderTable();
    });

    document.querySelectorAll('th.sortable').forEach(th => {
      th.addEventListener('click', function () {
        const column = this.getAttribute('data-sort');
        if (sortColumn === column) {
          sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
          sortColumn = column;
          sortDirection = 'asc';
        }
        renderTable();
      });
    });
  });
</script>
@endsection
