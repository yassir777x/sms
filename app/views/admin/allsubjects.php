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
            $h4 = 'All Subjects';
            require "../app/views/components/section_navbar.php"
            ?>

            <div class="classes_cards">
                <?php foreach ($all_subjects as $subject) : ?>
                    <div class="subject_card class_card">
                        <div class="class_name_actions">
                            <div class="actions">
                                <div class="delete">
                                    <a href="index.php?controller=admin&action=removesubject&delete_id=<?= $subject['id_subject'] ?>">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="red"
                                            viewBox="0 0 24 24">

                                            <path
                                                d="M17 6V4c0-1.1-.9-2-2-2H9c-1.1 0-2 .9-2 2v2H2v2h2v12c0 1.1.9 2 2 2h12c1.1 0 2-.9 2-2V8h2V6zM9 4h6v2H9zM6 20V8h12v12z">
                                            </path>
                                            <path d="M9 10h2v8H9zM13 10h2v8h-2z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="class_info">
                            <h4><?php echo strtoupper($subject['subject_name']) ?></h4>
                            <svg xmlns="http://www.w3.org/2000/svg" width="43" height="43"
                                fill="blue" viewBox="0 0 24 24">
                                <path d="m20,4h-8.59l-1.41-1.41c-.38-.38-.88-.59-1.41-.59h-4.59c-1.1,0-2,.9-2,2v14c0,1.1.9,2,2,2h16c1.1,0,2-.9,2-2V6c0-1.1-.9-2-2-2Zm0,14H4s0-12,0-12h16v12Z"></path>
                            </svg>
                        </div>

                        <div class="subject_students">
                            <p>Total Student : <span>99</span> </p>
                        </div>
                        
                    </div>
                <?php endforeach ?>

                <!-- ? ADD CLASS  -->
                <a href="index.php?controller=admin&action=addsubject" class="add_card">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path d="M3 13h8v8h2v-8h8v-2h-8V3h-2v8H3z"></path>
                    </svg>
                    <h5>New</h5>
                </a>
            </div>

        </section>
    </main>
    <script src="assets/js/sidebar.js"></script>
</body>

</html>