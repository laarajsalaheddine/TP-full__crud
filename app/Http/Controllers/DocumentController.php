use App\Models\Student;

<?php
namespace App\Http\Controllers;


class DocumentController extends Controller
{
    // Create
    public function store()
    {
        Student::create([...]);
    }

    // Read
    public function index()
    {
        return Student::all();
    }

    public function show($id)
    {
        return Student::find($id);
    }

    public function filter()
    {
        return Student::where('age', '>', 18)->get();
    }

    // Update
    public function update($id)
    {
        $student = Student::find($id);
        $student->update(['age' => 21]);
    }

    // Delete
    public function destroy($id)
    {
        $student = Student::find($id);
        $student->delete();
    }
}
