
<?php

// Include header
include 'header.php';

// Students array
$students = [
    ["name" => "Ali", "marks" => 95],
    ["name" => "Sara", "marks" => 85],
    ["name" => "Ahmed", "marks" => 75],
    ["name" => "Ayesha", "marks" => 65],
    ["name" => "Hamza", "marks" => 45]
];

// Function to calculate grade
function calculateGrade($marks) {

    if ($marks >= 90) {
        return "A";
    } elseif ($marks >= 80) {
        return "B";
    } elseif ($marks >= 70) {
        return "C";
    } elseif ($marks >= 60) {
        return "D";
    } else {
        return "F";
    }
}

// Calculate total marks
$totalMarks = 0;

foreach ($students as $student) {
    $totalMarks += $student["marks"];
}

// Calculate class average
$average = $totalMarks / count($students);

?>

<section class="card">

    <h2>Student Results</h2>

    <p class="description">
        Complete list of student marks and grades.
    </p>

    <table>

        <thead>
            <tr>
                <th>#</th>
                <th>Student Name</th>
                <th>Marks</th>
                <th>Grade</th>
            </tr>
        </thead>

        <tbody>

            <?php $number = 1; ?>

            <?php foreach ($students as $student): ?>

                <tr>
                    <td><?php echo $number++; ?></td>

                    <td>
                        <?php echo htmlspecialchars($student["name"]); ?>
                    </td>

                    <td>
                        <?php echo $student["marks"]; ?>/100
                    </td>

                    <td>
                        <span class="grade">
                            <?php echo calculateGrade($student["marks"]); ?>
                        </span>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

    <div class="average">
        <h3>Class Average</h3>

        <p>
            <?php echo number_format($average, 2); ?> / 100
        </p>
    </div>

</section>

<?php

// Include footer
include 'footer.php';

?>
