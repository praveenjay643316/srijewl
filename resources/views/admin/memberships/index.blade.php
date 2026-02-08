@extends('layouts.admin')

@section('content')
<div class="card">
  <h5 class="card-header pb-0 text-md-start text-center">Memberships</h5>

  <div class="card-body">
    <!-- Top Controls -->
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

    <!-- Table -->
    <div class="table-responsive card-datatable text-nowrap">
      <table class="datatables-ajax table table-bordered" id="membershipTable">
        <thead>
          <tr>
            <th>#</th>
            <th data-sort="name" class="sortable">Name</th>
            <th data-sort="relationship_name" class="sortable">Relationship Name</th>
            <th data-sort="address" class="sortable">Address</th>
            <th data-sort="date_of_birth" class="sortable">DOB</th>
            <th data-sort="date_of_anniversary" class="sortable">Anniversary</th>
            <th data-sort="phone" class="sortable">Phone</th>
            <th>Aadhar</th>
            <th>PAN</th>
            <th>Referral</th>
            <th>Gas Bill</th>
            <th>Live Photo</th>
            <th data-sort="created_at" class="sortable">Created</th>
          </tr>
        </thead>
        <tbody>
          <!-- JS will populate -->
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="mt-3 d-flex justify-content-between">
      <div><span id="entryCount"></span></div>
      <div id="pagination" class="btn-group"></div>
    </div>
  </div>
</div>

<!-- Styles -->
<style>
  .sortable { cursor: pointer; }
  .sortable::after { content: ' ⇅'; font-size: 12px; }
  .table img { border-radius: 6px; border: 1px solid #ddd; }
</style>

<!-- Script -->
<script>
  let allMembers = @json($memberships);
  let filteredMembers = [...allMembers];
  let currentPage = 1;
  let perPage = 10;
  let sortColumn = null;
  let sortDirection = 'asc';

  function formatDate(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function renderTable() {
    if (sortColumn) {
      filteredMembers.sort((a, b) => {
        const valA = a[sortColumn] ?? '';
        const valB = b[sortColumn] ?? '';
        return sortDirection === 'asc'
          ? valA.toString().localeCompare(valB)
          : valB.toString().localeCompare(valA);
      });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredMembers.slice(start, start + perPage);

    let html = '';
    paginated.forEach((m, i) => {
      html += `
        <tr>
          <td>${start + i + 1}</td>
          <td>${m.name ?? ''}</td>
          <td>${m.relationship_name ?? ''}</td>
          <td>${m.address ?? ''}</td>
          <td>${formatDate(m.date_of_birth)}</td>
          <td>${m.date_of_anniversary ? formatDate(m.date_of_anniversary) : '—'}</td>
          <td>${m.phone ?? ''}</td>
          <td>${m.aadhar_number ?? ''}</td>
          <td>${m.pan_number ?? ''}</td>
          <td>${m.referral_number ?? ''}</td>
          <td>${m.gas_bill_photo_url ? `<img src="${m.gas_bill_photo_url}" width="60">` : '—'}</td>
          <td>${m.live_photo_url ? `<img src="${m.live_photo_url}" width="60">` : '—'}</td>
          <td>${formatDate(m.created_at)}</td>
        </tr>`;
    });

    document.querySelector('#membershipTable tbody').innerHTML = html;
    document.getElementById('entryCount').innerText =
      `Showing ${start + 1} to ${start + paginated.length} of ${filteredMembers.length} entries`;
    renderPagination();
  }

  function renderPagination() {
    const totalPages = Math.ceil(filteredMembers.length / perPage);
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

  function filterMembers(term) {
    const lower = term.toLowerCase();
    filteredMembers = allMembers.filter(m =>
      (m.name ?? '').toLowerCase().includes(lower) ||
      (m.phone ?? '').toLowerCase().includes(lower) ||
      (m.address ?? '').toLowerCase().includes(lower) ||
      (m.relationship_name ?? '').toLowerCase().includes(lower)
    );
    currentPage = 1;
    renderTable();
  }

  document.addEventListener('DOMContentLoaded', () => {
    renderTable();

    document.getElementById('entriesPerPage').addEventListener('change', function () {
      perPage = parseInt(this.value);
      currentPage = 1;
      renderTable();
    });

    document.getElementById('searchBox').addEventListener('input', function () {
      filterMembers(this.value);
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
