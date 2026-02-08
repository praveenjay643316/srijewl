@extends('layouts.admin')

@section('content')
<div class="card">
    <h5 class="card-header pb-0 text-md-start text-center">Offers</h5>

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
                <input type="text" id="searchBox" class="form-control d-inline w-50" placeholder="Search Offers...">
                <a href="{{ route('offers.create') }}" class="btn btn-primary ms-2">Create New Offer</a>
            </div>
        </div>

        <div class="table-responsive card-datatable text-nowrap">
            <table class="datatables-ajax table table-bordered" id="offersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th data-sort="title" class="sortable">Title</th>
                        <th>Description</th>
                        <th data-sort="price_limit" class="sortable">Price Limit</th>
                        <th data-sort="discount_percent" class="sortable">Discount (%)</th>
                        <th data-sort="active_status" class="sortable">Status</th>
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

<script>
let allOffers = [];
let filteredOffers = [];
let currentPage = 1;
let perPage = 10;
let sortColumn = null;
let sortDirection = 'asc';

function formatDate(dateString) {
    const options = { year: 'numeric', month: 'short', day: '2-digit', hour: 'numeric', minute: 'numeric', hour12: true };
    return new Date(dateString).toLocaleString('en-US', options);
}

function renderTable() {
    if(sortColumn){
        filteredOffers.sort((a,b)=>{
            const valA = a[sortColumn]??'';
            const valB = b[sortColumn]??'';
            if(typeof valA==='string') return sortDirection==='asc'?valA.localeCompare(valB):valB.localeCompare(valA);
            return sortDirection==='asc'?valA-valB:valB-valA;
        });
    }

    const start = (currentPage-1)*perPage;
    const paginated = filteredOffers.slice(start,start+perPage);

    let tableBody = '';
    paginated.forEach((offer,index)=>{
        const statusBadge = offer.active_status==1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
        tableBody += `
        <tr>
            <td>${start+index+1}</td>
            <td>${offer.title}</td>
            <td>${offer.description}</td>
            <td>${offer.price_limit}</td>
            <td>${offer.discount_percent}</td>
            <td>${statusBadge}</td>
            <td>${formatDate(offer.created_at)}</td>
            <td>
                <a href="/offers/${offer.id}/edit" class="icon-btn text-warning" title="Edit"><i class="bx bx-edit"></i></a>
                <button class="icon-btn text-danger" title="Delete" onclick="deleteOffer(${offer.id})"><i class="bx bx-trash"></i></button>
            </td>
        </tr>`;
    });

    document.querySelector('#offersTable tbody').innerHTML = tableBody;
    document.getElementById('entryCount').innerText = `Showing ${start+1} to ${start+paginated.length} of ${filteredOffers.length} entries`;
    renderPagination();
}

function renderPagination(){
    const totalPages = Math.ceil(filteredOffers.length/perPage);
    const pagination = document.getElementById('pagination');
    pagination.innerHTML='';
    for(let i=1;i<=totalPages;i++){
        pagination.innerHTML+=`<button class="btn btn-sm ${i===currentPage?'btn-primary':'btn-outline-primary'}" onclick="goToPage(${i})">${i}</button>`;
    }
}

function goToPage(page){currentPage=page; renderTable();}

function filterOffers(searchTerm){
    filteredOffers = allOffers.filter(c=>c.title.toLowerCase().includes(searchTerm.toLowerCase()));
    currentPage=1;
    renderTable();
}

function fetchOffers(){
    fetch('{{ route("offers.data") }}')
    .then(res=>res.json())
    .then(res=>{
        allOffers = res.data;
        filteredOffers = [...allOffers];
        renderTable();
    })
    .catch(err=>{ console.error(err); alert('Error loading offers.'); });
}

function deleteOffer(id){
    if(confirm('Are you sure you want to delete this offer?')){
        fetch(`/offers/${id}`,{
            method:'DELETE',
            headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'}
        })
        .then(res=>res.json())
        .then(res=>{
            if(res.success) fetchOffers();
            else alert('Failed to delete offer.');
        });
    }
}

document.addEventListener('DOMContentLoaded',()=>{
    fetchOffers();
    document.getElementById('searchBox').addEventListener('input', e=>filterOffers(e.target.value));
    document.getElementById('entriesPerPage').addEventListener('change', e=>{
        perPage=parseInt(e.target.value); currentPage=1; renderTable();
    });
    document.querySelectorAll('th.sortable').forEach(th=>{
        th.addEventListener('click',function(){
            const column = this.getAttribute('data-sort');
            if(sortColumn===column) sortDirection = sortDirection==='asc'?'desc':'asc';
            else { sortColumn=column; sortDirection='asc'; }
            renderTable();
        });
    });
});
</script>
@endsection
