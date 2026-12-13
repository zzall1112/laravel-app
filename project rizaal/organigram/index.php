<?php
// Data untuk guru (wali kelas)
$teacher = [
    'name' => 'Bu Ani Wijaya, S.Pd',
    'role' => 'Wali Kelas',
    'subjects' => 'Matematika & Fisika',
    'image' => 'https://placeholder-image-service.onrender.com/image/96x96?prompt=Professional%20teacher%20with%20friendly%20smile%20wearing%20glasses&id=teacher-001&customer_id=cus_T1IGUNRg0bSFuO',
    'alt' => 'Portrait of class teacher smiling professionally',
    'id' => 'teacher'
];

// Data untuk siswa (organisasi kelas)
$students = [
    [
        'name' => 'Rafi Ahmad',
        'role' => 'Ketua Kelas',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20leadership%20qualities%20and%20confident%20expression&id=student-001&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of class president student with confident expression',
        'id' => 'student1',
        'border_color' => 'border-accent'
    ],
    [
        'name' => 'Siti Nurhaliza',
        'role' => 'Wakil Ketua',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20friendly%20demeanor%20and%20helpful%20expression&id=student-002&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of vice class president student with friendly smile',
        'id' => 'student2',
        'border_color' => 'border-secondary'
    ],
    [
        'name' => 'Dewi Lestari',
        'role' => 'Sekretaris',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20organized%20appearance%20and%20studious%20expression&id=student-003&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of class secretary student with organized appearance',
        'id' => 'student3',
        'border_color' => 'border-muted'
    ],
    [
        'name' => 'Budi Santoso',
        'role' => 'Bendahara',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20responsible%20appearance%20and%20trustworthy%20expression&id=student-004&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of class treasurer student with responsible appearance',
        'id' => 'student4',
        'border_color' => 'border-destructive'
    ],
    [
        'name' => 'Maya Pertiwi',
        'role' => 'Anggota',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20creative%20expression%20and%20artistic%20style&id=student-005&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of creative student with artistic style and expression',
        'id' => 'student5',
        'border_color' => 'border-border'
    ],
    [
        'name' => 'Rangga Pratama',
        'role' => 'Anggota',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20sporty%20appearance%20and%20athletic%20build&id=student-006&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of athletic student with sporty appearance and energetic expression',
        'id' => 'student6',
        'border_color' => 'border-border'
    ],
    [
        'name' => 'Ahmad Fauzi',
        'role' => 'Anggota',
        'image' => 'https://placeholder-image-service.onrender.com/image/64x64?prompt=High%20school%20student%20with%20studious%20appearance%20and%20focused%20expression&id=student-007&customer_id=cus_T1IGUNRg0bSFuO',
        'alt' => 'Portrait of studious student with focused expression and academic appearance',
        'id' => 'student7',
        'border_color' => 'border-border'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organigram Kelas X IPA 1</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        background: 'hsl(0 0% 100%)',
                        foreground: 'hsl(222.2 84% 4.9%)',
                        primary: 'hsl(221.2 83.2% 53.3%)',
                        secondary: 'hsl(210 40% 96.1%)',
                        muted: 'hsl(210 40% 96.1%)',
                        accent: 'hsl(217.2 91.2% 59.8%)',
                        destructive: 'hsl(0 84.2% 60.2%)',
                        card: 'hsl(0 0% 100%)',
                        border: 'hsl(214.3 31.8% 91.4%)',
                        'muted-foreground': 'hsl(215.4 16.3% 46.9%)',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        * {
            font-family: 'Inter', sans-serif;
        }
        .card-hover {
            transition: all 0.3s ease;
            transform: translateY(0);
        }
        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
    </style>
</head>
<body class="min-h-screen bg-background p-6">
    <div class="max-w-6xl mx-auto">
        <header class="text-center mb-12">
            <h1 class="text-4xl font-bold text-primary mb-4">Struktur Kelas X IPA 1</h1>
            <p class="text-muted-foreground">Tahun Ajaran 2024/2025</p>
        </header>

        <!-- Teacher Section -->
        <div class="flex justify-center mb-16">
            <div 
                class="bg-card border border-border rounded-xl p-6 shadow-lg card-hover cursor-pointer w-64 text-center"
                onclick="selectMember('<?php echo $teacher['id']; ?>')"
                id="<?php echo $teacher['id']; ?>-card"
            >
                <div class="w-24 h-24 mx-auto mb-4 rounded-full overflow-hidden border-2 border-primary">
                    <img 
                        src="<?php echo $teacher['image']; ?>" 
                        alt="<?php echo $teacher['alt']; ?>" 
                        class="w-full h-full object-cover"
                    />
                </div>
                <h3 class="text-xl font-semibold text-foreground"><?php echo $teacher['name']; ?></h3>
                <p class="text-muted-foreground"><?php echo $teacher['role']; ?></p>
                <p class="text-sm text-accent mt-2"><?php echo $teacher['subjects']; ?></p>
            </div>
        </div>

        <!-- Students Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            <?php foreach ($students as $student): ?>
            <div 
                class="bg-card border border-border rounded-xl p-4 shadow-md card-hover cursor-pointer"
                onclick="selectMember('<?php echo $student['id']; ?>')"
                id="<?php echo $student['id']; ?>-card"
            >
                <div class="w-16 h-16 mx-auto mb-3 rounded-full overflow-hidden border <?php echo $student['border_color']; ?>">
                    <img 
                        src="<?php echo $student['image']; ?>" 
                        alt="<?php echo $student['alt']; ?>" 
                        class="w-full h-full object-cover"
                    />
                </div>
                <h4 class="text-lg font-medium text-foreground text-center"><?php echo $student['name']; ?></h4>
                <p class="text-sm <?php echo (strpos($student['role'], 'Anggota') !== false ? 'text-muted-foreground' : ''); ?> text-center"><?php echo $student['role']; ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        let selectedMember = null;
        
        function selectMember(memberId) {
            // Remove ring from all cards
            const allCards = document.querySelectorAll('[id$="-card"]');
            allCards.forEach(card => {
                card.classList.remove('ring-2', 'ring-primary');
            });
            
            // Add ring to selected card
            const selectedCard = document.getElementById(`${memberId}-card`);
            if (selectedCard) {
                selectedCard.classList.add('ring-2', 'ring-primary');
            }
            
            selectedMember = memberId;
        }
    </script>
</body>
</html>