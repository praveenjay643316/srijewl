@extends('layouts.admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-6 row-gap-4">

    <div class="d-flex flex-column justify-content-center">
      <h4 class="mb-1">View All Agents</h4>
      
    </div>
    <div class="d-flex align-content-center flex-wrap gap-4">
    <a href="<?php echo base_url(); ?>Admin/add_agents">
      <button type="submit" class="btn btn-primary">Add Agents</button>
</a>
    </div>

  </div>
<div class="card">
  <h5 class="card-header pb-0 text-md-start text-center me-2">Agents list</h5>
  <div class="card-datatable table-responsive text-nowrap">
    <table class="dt-responsive table border-top category" id="categoryTable">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Image</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($agentlist as $agent) {
                $valueurl = $agent->id;
                $rechangeurl = $this->Register_Model->changeurl($valueurl);
                $text = ($cat->status == 1) ? 'Active' : 'Inactive';
            ?>
            <tr>
                <td><?= $i ?></td>
                <td><?= $agent->agents_name; ?></td>
                <td><?= $agent->phone_number; ?></td>
                <td><?= $agent->agents_email; ?></td>
                <td>
                    <a href="../assets/img/agents_photo/<?=$agent->agents_photo; ?>" data-lightbox="image-1" data-title="My caption"><img width="80px" height="80px"  src="../assets/img/agents_photo/<?= $agent->agents_photo; ?>"></a>
                </td>
                
                
                <!--<td><?= $agent->status_act; ?></td>-->
                
                <td>
                  <?php if ($agent->status_act == 0): ?>
                    <span class="badge bg-label-danger">Inactive</span>
                  <?php else: ?>
                    <span class="badge bg-label-success">Active</span>
                  <?php endif; ?>
                </td>

                
                <td class="project-actions text-right">
                    <a class="btn btn-info btn-sm" 
                       href="<?php echo base_url(); ?>admin/edit_agents?token=<?php echo $rechangeurl; ?>">
                        <i class="fas fa-pencil-alt"></i>
                    </a>
                    <button type="button" class="btn btn-danger btn-sm delagent" 
                            href="javascript:void(0);" id="<?php echo $agent->id; ?>">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </td>
            </tr>
            <?php $i++; } ?>
        </tbody>
        <tfoot>
            <tr>
               <th>S.No</th>
                <th>Name</th>
                <th>Phone Number</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </tfoot>
    </table>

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
</style>

<script>
let allCategories = [];
let filteredCategories = [];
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
  const date = new Date(dateString);
  return date.toLocaleString('en-US', options);
}

function renderTable() {
  if (sortColumn) {
    filteredCategories.sort((a, b) => {
      const valA = a[sortColumn];
      const valB = b[sortColumn];
      if (typeof valA === 'string') {
        return sortDirection === 'asc' ? valA.localeCompare(valB) : valB.localeCompare(valA);
      }
      return sortDirection === 'asc' ? valA - valB : valB - valA;
    });
  }

  const start = (currentPage - 1) * perPage;
  const paginated = filteredCategories.slice(start, start + perPage);

  let tableBody = '';
  paginated.forEach((cat, index) => {
    tableBody += `
      <tr>
        <td>${start + index + 1}</td>
        <td>${cat.name}</td>
        <td>${cat.menu?.name || '-'}</td>
        <td><span class="badge bg-${cat.status == 1 ? 'success' : 'secondary'}">${cat.status == 1 ? 'Active' : 'Inactive'}</span></td>
        <td>${formatDate(cat.created_at)}</td>
        <td>
          <a href="/categories/${cat.id}/edit" class="btn btn-sm btn-warning">Edit</a>
          <button class="btn btn-sm btn-danger" onclick="deleteCategory(${cat.id})">Delete</button>
        </td>
      </tr>`;
  });

  document.querySelector('#categoryTable tbody').innerHTML = tableBody;
  document.getElementById('entryCount').innerText = `Showing ${start + 1} to ${start + paginated.length} of ${filteredCategories.length} entries`;
  renderPagination();
}

function renderPagination() {
  const totalPages = Math.ceil(filteredCategories.length / perPage);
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

function filterCategories(searchTerm) {
  filteredCategories = allCategories.filter(c => c.name.toLowerCase().includes(searchTerm.toLowerCase()));
  currentPage = 1;
  renderTable();
}

function fetchCategories() {
  fetch('{{ route('categories.data') }}')
    .then(res => {
      if (!res.ok) throw new Error('Failed to fetch category data');
      return res.json();
    })
    .then(res => {
      allCategories = res.data;
      filteredCategories = allCategories;
      renderTable();
    })
    .catch(err => {
      console.error('Error fetching categories:', err);
      alert('Error loading categories. Check console or network tab for details.');
    });
}


function deleteCategory(id) {
  if (confirm('Are you sure you want to delete this category?')) {
    fetch(`/categories/${id}`, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      }
    })
    .then(res => res.json())
    .then(res => {
      if (res.success) {
        fetchCategories();
      } else {
        alert('Failed to delete category.');
      }
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  fetchCategories();

  document.getElementById('searchBox').addEventListener('input', function () {
    filterCategories(this.value);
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
