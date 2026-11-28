<?php
$pageTitle = 'FAQ';
require 'includes/header.php';

$faq = [
    [
        'question' => 'Who can attend the conference?',
        'answer'   => 'Students, professionals and academics are all welcome. You must register first.'
    ],
    [
        'question' => 'Is the registration free?',
        'answer'   => 'Yes. Registration is free, but places are limited.'
    ],
    [
        'question' => 'Do I need to bring a document?',
        'answer'   => 'Students may upload an enrollment certificate when they register, but its optional.'
    ],
    [
        'question' => 'How do I know my registration is accepted?',
        'answer'   => 'The organizers review each registration. Its status changes from pending to confirmed.'
    ],
    [
        'question' => 'Where can I ask other questions?',
        'answer'   => 'Use the Contact page and the organizers will answer you.'
    ],
];
?>

<h1>Frequently asked questions</h1>

<div class="faq">
<?php foreach ($faq as $item): ?>
    <div class="faq-item">
        <button type="button" class="faq-question">
            <?php echo htmlspecialchars($item['question']); ?>
        </button>
        <div class="faq-answer">
            <p><?php echo htmlspecialchars($item['answer']); ?></p>
        </div>
    </div>
<?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>