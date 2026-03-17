@extends('admin.layouts.app')

@section('content')
<style>
    svg.w-5.h-5 {
        width: 30px;
        height: 30px;
    }
    .shadow-sm.rounded-md a{
        text-decoration: none;
    }
    .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between {
        text-align: center;
    }
    .flex.justify-between.flex-1.sm\:hidden {
        text-align: end;
    }
    .flex.justify-between.flex-1.sm\:hidden a{
        color: black;
        text-decoration: none;
    }
</style>

        <div class="content-wrapper">
            <div class="row"> 
              <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Schools List</h4> 
                    
                    <input type="text" id="schoolSearch" class="form-control mb-3" placeholder="Search school...">

                    {{-- Prefer the standard session check --}}
                    @if (session('success'))
                      <div class="alert alert-success" role="alert"> 
                          {{ session('success') }}
                      </div>
                    @endif

                    <div class="table-responsive">
                      <table class="table table-striped">
                        <thead>
                          <tr>
                            <th> School Logo </th>
                            <th> School Name </th>
                            <th> School Email</th>
                            <th> School Contact </th>
                            <th> Action </th> 
                          </tr>
                        </thead>
                        <tbody>
                          @if($schools)
                            @foreach($schools as $school)
                              <tr>
                                <td class="py-1"> <img src="{{ $school->school_logo ?? '' }}" alt="image" /></td>
                                <td> {{ $school->campaign_name }} </td>
                                <td> {{ $school->school_contact_email }} </td>
                                <td> {{ $school->school_contact_mobile }} </td> 
                                <td> 
                                    <a href="{{ url('admin/school/edit/'. $school->id )}}" class="btn btn-primary btn-sm"><i class="mdi mdi-receipt-text-edit"></i></a>&nbsp;&nbsp;
                                    <a href="{{ url('admin/school/delete/'. $school->id)}}" class="btn btn-danger btn-sm"><i class="mdi mdi-trash-can-outline"></i></a>
                                </td>
                              </tr>
                            @endforeach
                          @endif 
                        </tbody>
                      </table>
                    </div>

                    {{-- Show pagination links if using paginate() --}}
                    @if($schools instanceof \Illuminate\Pagination\LengthAwarePaginator)
                      <div id="paginationWrapper" class="mt-3">
                        {{ $schools->links() }}
                        {{-- or: {{ $schools->links('pagination::bootstrap-4') }} --}}
                      </div>
                    @endif
                  </div>
                </div>
              </div>
            </div>
          </div>
          
        


<script>
document.getElementById('schoolSearch').addEventListener('keyup', function () {
    let value = this.value;

    fetch("{{ url('admin/school/search') }}?q=" + value)
        .then(res => res.text())
        .then(html => {
            document.querySelector("table tbody").innerHTML = html;
        });
});
</script>
          
<script>
document.getElementById('schoolSearch').addEventListener('keyup', function () {
    let value = this.value.trim();

    // If search box empty → show pagination + reload original page
    if (value === "") {
        document.getElementById('paginationWrapper').style.display = "block";
        location.reload(); // default 10 rows wapas
        return;
    }

    // Search mode → hide pagination
    document.getElementById('paginationWrapper').style.display = "none";

    fetch("{{ url('admin/school/search') }}?q=" + value)
        .then(res => res.text())
        .then(html => {
            document.querySelector("table tbody").innerHTML = html;
        });
});
</script>

@endsection