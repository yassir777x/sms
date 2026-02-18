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
            $h4 = 'School Settings';
            require "../app/views/components/section_navbar.php"
            ?>

            <div class="form_wrapper">
                <form action="index.php?controller=admin&action=schoolSettingsHandling" method="POST">
                    <h1 class="page_title">School Information</h1>
                    <div class="form_semi_title">
                        Student information
                    </div>
                    <div class="inputs_wrapper">
                        <?php require "../app/views/components/forms.php"; ?>
                        <?php foreach ($forms['school'] as $form):  ?>
                            <div class="input_wrapper">
                                <label for="<?php echo $form['for'] ?>">
                                    <?php echo $form['label'] ?>
                                </label>
                                <input
                                    type="<?php echo $form['type'] ?>"
                                    name="<?php echo $form['for'] ?>"
                                    value="<?php echo $old[$form['label']] ?? ''?>"
                                    placeholder="<?php echo $form['placeholder'] ?>" />
                                <div class="error">
                                    <?php echo $errors[$form['error']] ?? ''; ?>
                                </div>
                            </div>
                        <?php endforeach ?>
                        <div style="width: 350px;"></div>
                    </div>
                    <div class="buttons">
                        <button type="reset">Reset</button>
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>

            <?php
            // echo "<pre>";
            // print_r($school);
            // echo "</pre>";
            ?>
        </section>
    </main>
    <script src="assets/js/sidebar.js"></script>
</body>

</html>