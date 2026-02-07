<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اختر الاختبار</title>
    <link rel="stylesheet" href="style.css"> <style>
        /* ستايلات إضافية خاصة بصفحة الاختيار لتبدو أجمل */
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f4f7f6;
            font-family: 'Arial', sans-serif;
            color: #333;
            margin: 0;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        h1 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2.2em;
        }
        .quiz-options a {
            display: block;
            background-color: #3498db;
            color: white;
            padding: 15px 25px;
            margin: 15px 0;
            border-radius: 8px;
            text-decoration: none;
            font-size: 1.1em;
            transition: background-color 0.3s ease, transform 0.2s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }
        .quiz-options a:hover {
            background-color: #2980b9;
            transform: translateY(-3px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>اختر الاختبار الذي تريده</h1>
        <div class="quiz-options">

            <a href="ligs/laliga_quiz/laliga_e_1.php">اختبار الدوري الإسباني 1 (مستوى سهل)</a>
            <a href="ligs/laliga_quiz/laliga_h_1.php">اختبار الدوري الإسباني 1 (مستوى صعب)</a>
            <a href="ligs/laliga_quiz/laliga_h_2.php">اختبار الدوري الإسباني 2 (مستوى صعب)</a>
            <a href="ligs/laliga_quiz/laliga_h_3.php">اختبار الدوري الإسباني 3 (مستوى صعب)</a>

            <a href="ligs/saudi_lig_quiz/rl_h_1.php">اختبار الدوري السعودي 1  (مستوى صعب)</a>
            <a href="ligs/saudi_lig_quiz/rl_e_1.php">اختبار الدوري السعودي 1  (مستوى سهل)</a>

            <a href="ligs/italian_lig_quiz/cl_h_1.php">اختبار الدوري الإيطالي 1 (مستوى صعب)</a>
            <a href="ligs/italian_lig_quiz/cl_h_1.php">اختبار الدوري الإيطالي 1 (مستوى سهل)</a>

            <a href="ligs/primer_lig_quiz/primer_lig_e_1.php">اختبار الدوري الانجليزي 1 (مستوى سهل)</a>
            <a href="ligs/primer_lig_quiz/primer_lig_h_1.php">اختبار الدوري الانجليزي 1 (مستوى صعب)</a>

            <a href="clubs/real_madrid/real_madrid_e_1.php">اختبار عن نادي ريال مدريد 1 (مستوى سهل)</a>
            <a href="clubs/barcelona/barcelona_h_1.php">اختبار عن نادي برشلونة 1 (مستوى صعب)</a>
        </div>
    </div>
</body>
</html>