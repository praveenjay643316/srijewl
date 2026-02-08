@extends('layouts.admin')

@section('content')
<div class="card">
  <h5 class="card-header pb-0 text-md-start text-center">Live Orders</h5>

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
      <table class="datatables-ajax table table-bordered" id="liveOrderTable">
        <thead>
          <tr>
            <th>#</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Product Name</th>
            <th>Gram</th>
            <th>Gold/Silver</th>
            <th>Other Info</th>
            <th>Status</th>
            <th>Created</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <!-- Filled dynamically -->
        </tbody>
      </table>
    </div>

    <div class="mt-3 d-flex justify-content-between">
      <div><span id="entryCount"></span></div>
      <div id="pagination" class="btn-group"></div>
    </div>
  </div>
</div>

<!-- ✅ STATUS UPDATE MODAL -->
<div class="modal fade" id="statusModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Update Order Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="statusForm">
          <input type="hidden" id="orderId">
          <div class="mb-3">
            <label class="form-label">Select Status</label>
            <select id="statusSelect" class="form-select" required></select>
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
  .badge { font-size: 0.75rem; }
</style>

<script>
  let allOrders = @json($liveorders);
  let filteredOrders = [...allOrders];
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
      filteredOrders.sort((a, b) => {
        const valA = a[sortColumn] ?? '';
        const valB = b[sortColumn] ?? '';
        if (typeof valA === 'string') return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
        return sortDirection === 'asc' ? valA - valB : valB - valA;
      });
    }

    const start = (currentPage - 1) * perPage;
    const paginated = filteredOrders.slice(start, start + perPage);

    let tableBody = '';
    paginated.forEach((order, index) => {
      const statusClass =
        order.status === 'completed' ? 'success' :
        order.status === 'cancelled' ? 'danger' :
        order.status === 'processing' ? 'info' : 'warning';

      const actionBtn =
        order.status === 'completed'
          ? `<span class="text-muted">--</span>` // hide button
          : `<button class="btn btn-sm btn-outline-primary" onclick="openStatusModal(${order.id}, '${order.status ?? 'pending'}')">Update</button>`;

      tableBody += `
        <tr>
          <td>${start + index + 1}</td>
          <td>${order.name ?? ''}</td>
          <td>${order.phone ?? ''}</td>
          <td>${order.product?.name ?? ''}</td>
          <td>${order.gram ?? ''}</td>
          <td>${order.gold_or_silver ? order.gold_or_silver.charAt(0).toUpperCase() + order.gold_or_silver.slice(1) : ''}</td>
          <td>${order.other_info ?? ''}</td>
          <td><span class="badge bg-${statusClass}">${order.status ?? ''}</span></td>
          <td>${formatDate(order.created_at)}</td>
          <td>${actionBtn}</td>
        </tr>`;
    });

    document.querySelector('#liveOrderTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText =
      `Showing ${start + 1} to ${start + paginated.length} of ${filteredOrders.length} entries`;
    renderPagination();
  }

  function renderPagination() {
    const totalPages = Math.ceil(filteredOrders.length / perPage);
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

  function filterOrders(searchTerm) {
    const lower = searchTerm.toLowerCase();
    filteredOrders = allOrders.filter(o =>
      (o.name ?? '').toLowerCase().includes(lower) ||
      (o.phone ?? '').toLowerCase().includes(lower) ||
      (o.gold_or_silver ?? '').toLowerCase().includes(lower) ||
      (o.status ?? '').toLowerCase().includes(lower)
    );
    currentPage = 1;
    renderTable();
  }

  // ✅ Dynamically set status options
  function openStatusModal(orderId, currentStatus) {
    const select = document.getElementById('statusSelect');
    select.innerHTML = ''; // clear old options

    const statuses = ['pending', 'processing', 'completed', 'cancelled'];
    let availableStatuses = [];

    if (currentStatus === 'pending') {
      availableStatuses = statuses; // show all
    } else if (currentStatus === 'processing') {
      availableStatuses = ['processing', 'completed', 'cancelled']; // no "pending"
    } else if (currentStatus === 'cancelled') {
      availableStatuses = ['cancelled']; // locked
    } else if (currentStatus === 'completed') {
      // no modal for completed orders
      return;
    }

    availableStatuses.forEach(st => {
      const option = document.createElement('option');
      option.value = st;
      option.textContent = st.charAt(0).toUpperCase() + st.slice(1);
      if (st === currentStatus) option.selected = true;
      select.appendChild(option);
    });

    document.getElementById('orderId').value = orderId;

    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
  }

  // ✅ Update status via AJAX
  document.getElementById('statusForm').addEventListener('submit', function (e) {
    e.preventDefault();
    const orderId = document.getElementById('orderId').value;
    const newStatus = document.getElementById('statusSelect').value;

    fetch(`/admin/liveorders/${orderId}/status`, {
      method: 'PUT',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}',
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ status: newStatus })
    })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const order = allOrders.find(o => o.id == orderId);
          if (order) order.status = newStatus;
          renderTable();
          bootstrap.Modal.getInstance(document.getElementById('statusModal')).hide();
        } else {
          alert('Failed to update status.');
        }
      })
      .catch(() => alert('Error updating status.'));
  });

  document.addEventListener('DOMContentLoaded', () => {
    renderTable();

    document.getElementById('searchBox').addEventListener('input', function () {
      filterOrders(this.value);
    });

    document.getElementById('entriesPerPage').addEventListener('change', function () {
      perPage = parseInt(this.value);
      currentPage = 1;
      renderTable();
    });
  });
</script>
@endsection
