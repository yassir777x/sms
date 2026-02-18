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
            $h4 = 'Add class';
            require "../app/views/components/section_navbar.php"
            ?>

            <form action="index.php?controller=admin&action=addClassHandling" method="POST" class="class_form">
                <h1 class="page_title">Add Class</h1>

                <div class="class_wrapper">

                    <?php require "../app/views/components/forms.php"; ?>
                    <?php foreach ($forms['class'] as $form):    ?>
                        <div class="input_wrapper">
                            <label for="<?php echo $form['for'] ?>">
                                <?php echo $form['label'] ?>
                            </label>

                            <input
                                type="<?php echo $form['type'] ?>"
                                name="<?php echo $form['for'] ?>"
                                placeholder="<?php echo $form['placeholder'] ?? '' ?>"
                                value="<?php echo $class_old ?>" 
                                required
                                />
                            <div class="error">
                                <?php echo $class_error ?>
                            </div>

                        </div>

                    <?php endforeach   ?>
                    <div class="buttons">
                        <button type="submit" class="reset" name="reset">Reset</button>
                        <button type="submit">Submit</button>
                    </div>
                </div>
            </form>

        </section>
    </main>
    <script src="assets/js/sidebar.js"></script>
</body>

</html>