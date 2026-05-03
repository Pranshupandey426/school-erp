@foreach($students as $student)
<tr>
  <td>{{ $student->name }}</td>
  <td>{{ $student->class }}</td>
  <td>{{ $student->section }}</td>
  <td>
    <a href="{{ route('fees.show', $student->id) }}" class="btn btn-info btn-sm">
      View Fee
    </a>
  </td>
</tr>
@endforeach