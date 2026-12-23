<div>
    <h1>ฟอร์มบันทึกข้อมูล</h1>
    <form action="{{ route('majors.store') }}" method="post">
        @csrf
        ชื่อแผนกภาษาไทย
        <input type="text" name="majorname_th" required><br>
        ชื่อแผนกภาษาอังกฤษ
        <input type="text" name="majorname_en" required><br>
        <input type="submit" value="บันทึกข้อมูล">
    </form>
</div>