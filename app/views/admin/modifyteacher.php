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
        <?php require "../app/views/components/navbar.php"  ?>
    </header>
    <main>
        <section>
            <?php require "../app/views/components/sidebar.php"  ?>
        </section>
        <section class="main_section">
            <?php
            $h4 = 'Modify Teacher';
            require "../app/views/components/section_navbar.php"
            ?>
            <?php
            echo "<pre>";
            // print_r($teacher);
            echo "</pre>";
            ?>
            <div class="form_wrapper">
                <form action="index.php?controller=admin&action=modifyTeacherHandling&id_teacher=<?php echo $teacher['id_user'] ?>" method="POST">
                    <h1 class="page_title">Add Teacher</h1>
                    <div class="form_semi_title">
                        Teacher information
                    </div>
                    <div class="inputs_wrapper">

                        <?php require "../app/views/components/forms.php"; ?>
                        <?php foreach ($forms['teacher'] as $form):    ?>
                            <div class="input_wrapper">
                                <label for="<?php echo $form['for'] ?>"><?php echo $form['label'] ?></label>
                                <?php if ($form['type'] !== 'select') { ?>

                                    <input
                                        type="<?php echo $form['type'] ?>"
                                        name="<?php echo $form['for'] ?>"
                                        value="<?php echo $teacher_old[$form['label']] ?? '' ?>"
                                        placeholder="<?php echo $form['placeholder'] ?? '' ?>">
                                <?php } else { ?>
                                    <select name="<?php echo $form['for'] ?>">
                                        <option value="none" selected disabled>
                                            <?php echo $form['label'] ?>
                                        </option>
                                        <?php foreach ($form['options'] as $option) : ?>
                                            <option
                                                value="<?php echo $option ?>"
                                                <?= (isset($teacher_old[$form['label']]) && $teacher_old[$form['label']] === $option) ? 'selected' : '' ?>>
                                                <?php echo $option ?></option>
                                        <?php endforeach ?>
                                    </select>
                                <?php } ?>

                                <div class="error">
                                    <?php echo $teacher_errors[$form['error']] ?? '' ?>
                                </div>
                            </div>
                        <?php endforeach   ?>
                        <div style="width: 350px;"></div>
                    </div>
                    <div class="buttons">
                        <button type="reset">Reset</button>
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>


        </section>
    </main>
    <script src="assets/js/sidebar.js"></script>
</body>

</html>