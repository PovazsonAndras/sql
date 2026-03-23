<?php
require_once "models/ListModel.php";
require_once "views/ListView.php";

class ListController
{
    private ListModel $model;
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
        $this->model = new ListModel($pdo);
    }

    public function handleRequest()
    {
        $year = $_GET['year'] ?? date("Y");
        $classId = $_GET['class_id'] ?? null;

        require_once "models/ClassModel.php";
        $classModel = new ClassModel($this->pdo);
        $classes = $classModel->getByYear($year);

        if ($classId) {
            $students = $this->model->getStudentsByClass($classId);
            $classAvg = $this->model->getClassAverage($classId);
            $classSubjectAvg = $this->model->getClassSubjectAverages($classId);
            $studentSubjectAvg = [];
            
            foreach ($students as $student) {
                $studentSubjectAvg[$student['id']] = $this->model->getStudentSubjectAverages($student['id']);
                $student['avg'] = $this->model->getStudentAverage($student['id']);
            }
        }

        ListView::render($classes, $year, $classId ?? null, $students ?? [], $classAvg ?? null, $classSubjectAvg ?? [], $studentSubjectAvg ?? []);
    }
}