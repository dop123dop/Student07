<div>
    <a href="{{ route('majors.create') }}">เพิ่มสาขา</a>
    <table border="1">
        <thead>
            <tr>
                <th>รหัส</th>
                <th>แผนกภาษาไทย</th>
                <th>แผนกภาษาอังกฤษ</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($majors as $major)
                <tr>
                    <td>{{ $major->id }}</td>
                    <td>{{ $major->majorname_th }}</td>
                    <td>{{ $major->majorname_en }}</td>
                    <td>
                        <a href="{{ route('majors.edit', $major->id) }}"><button>แก้ไข</button></a>
                        <form action="{{ route('majors.destroy', $major->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('ต้องการลบข้อมูลหรือไม่')">ลบ</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>