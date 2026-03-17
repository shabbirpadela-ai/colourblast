@foreach($schools as $school)
<tr>
    <td class="py-1"><img src="{{ $school->school_logo }}" width="50"></td>
    <td>{{ $school->campaign_name }}</td>
    <td>{{ $school->school_contact_email }}</td>
    <td>{{ $school->school_contact_mobile }}</td>
    <td>
        <a href="{{ url('admin/school/edit/'.$school->id) }}" class="btn btn-primary btn-sm">
            <i class="mdi mdi-receipt-text-edit"></i>
        </a>
        <a href="{{ url('admin/school/delete/'.$school->id)}}" class="btn btn-danger btn-sm">
            <i class="mdi mdi-trash-can-outline"></i>
        </a>
    </td>
</tr>
@endforeach