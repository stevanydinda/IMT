<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator IMT</title>

    <link rel="stylesheet" href="style.css?v=1.1">
</head>
<body>
    <!-- Wadah Utama -->
    <div class="container">
        <!-- Pembungkus Kalkulator -->
        <div class="calculator <?php echo isset($_POST['calculate']) ? 'calculating' : ''; ?>">
            
            <!-- Bagian Header -->
            <div class="header">
                <div class="icon">⏲️</div>
                <h1>IMT</h1>
                
            <!-- Tampilan Status IMT -->
            <div class="status">
               <?php
                 if (isset($_POST['calculate'])) {
                 $weight = floatval($_POST['weight']);
                 $height = floatval($_POST['height']);
                 $bmi = $weight / ($height * $height);
                ?>
            <div class="result fade-in">
                 <p class="bmi"> <?php echo number_format($bmi, 1); ?></p>
                 <p class="status">status: 
                <?php
                if ($bmi < 18.5) {
                    echo 'Kurus';
                } elseif ($bmi < 25) {
                    echo 'Normal';
                } elseif ($bmi < 30) {
                    echo 'Gemuk';
                } else {
                    echo 'Obesitas';
                }
                ?>
            </p>
        </div>
    <?php } ?>
</div>


            <!-- Form Input Data -->
            <form method="POST" id="bmiForm">
                <div class="input-group">
                    <!-- Input Berat -->
                    <input type="number" 
                           name="weight" 
                           placeholder="Berat Badan (kg)" 
                           step="0.1" 
                           required
                           value="<?php echo isset($_POST['weight']) ? $_POST['weight'] : ''; ?>">
                    
                    <!-- Input Tinggi -->
                    <input type="number" 
                           name="height" 
                           placeholder="Tinggi Badan (m)" 
                           step="0.01" 
                           required
                           value="<?php echo isset($_POST['height']) ? $_POST['height'] : ''; ?>">
                    
                    <!-- Pilihan Gender -->
                    <select name="gender" required>
                        <option value="">Pilih Gender</option>
                        <option value="male" <?php echo isset($_POST['gender']) && $_POST['gender'] == 'male' ? 'selected' : ''; ?>>
                            Laki-laki
                        </option>
                        <option value="female" <?php echo isset($_POST['gender']) && $_POST['gender'] == 'female' ? 'selected' : ''; ?>>
                            Perempuan
                        </option>
                    </select>
                </div>

                <!-- Tombol Hitung -->
                <div class="button-container">
                    <button type="submit" name="calculate" id="submitBtn">Submit</button>
                </div>
          
            </form>
        </div>
    </div>
</body>
</html>
