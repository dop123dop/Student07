<div>
    <h1>ฟอร์มแก้ไขข้อมูล</h1>
    <form action="{{ route('majors.update', $major)}}" method="post">
        @csrf
        @method('PUT')
        ชื่อแผนกภาษาไทย
        <input type="text" name="majorname_th" value="{{ $major->majorname_th }}"><br>
        ชื่อแผนกภาษาอังกฤษ
        <input type="text" name="majorname_en" value="{{ $major->majorname_en }}"><br>
        <input type="submit" value="บันทึกข้อมูล">
    </form>
</div>