<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <header>
        <?php require "../app/views/components/navbar.php" ?>
    </header>
    <main>
        <section>
            <?php require "../app/views/components/sidebar.php" ?>
        </section>
        <section class="main_section">
            <?php
            // echo "<pre>" ;
            //     print_r($filtredTeacherArray) ;    
            // echo "</pre>" ;
            // echo "<pre>" ;
            //     print_r($all_classes) ;    
            // echo "</pre>" ;
            ?>
            <?php
            $h4 = 'Assign subject';
            require "../app/views/components/section_navbar.php";
            ?>

            <form action="index.php?controller=admin&action=assignSubjectHandling" method="POST" class="class_form">
                <h1 class="page_title">Assign Subject</h1>
                <div class="class_wrapper">
                    <?php require "../app/views/components/forms.php" ?>
                    <?php foreach ($forms['assign_subject'] as $form) : ?>
                        <div class="input_wrapper">
                            <label for="<?php echo $form['for'] ?>">
                                <?php echo $form['label'] ?>
                            </label>
                            <select name="<?php echo $form['for'] ?>">
                                <option value="none" selected disabled>
                                    <?php echo $form['placeholder'] ?>
                                </option>
                                <?php foreach ($form['options'] as $option) : ?>
                                    <option value="<?php echo $option['id'] ?>">
                                        <?php echo $option['name'] ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                        <div class="error">
                            <?php echo $assign_subject_error[$form['error']] ?? '' ?>
                        </div>
                    <?php endforeach; ?>
                    <?php if (isset($assign_subject_error['assign_error'])) { ?>
                        <div class="error">
                            <?php
                            echo $assign_subject_error['assign_error'];
                            ?>
                        </div>
                    <?php } ?>
                    <div class="buttons">
                        <button type="reset">Reset</button>
                        <button type="submit">Submit</button>
                    </div>
                    </>
            </form>
        </section>
    </main>
    <script src="assets/js/sidebar.js"></script>
</body>

</html>