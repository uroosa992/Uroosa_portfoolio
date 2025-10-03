<?php
include_once "header.php";
?>
<br><br><br><br><br>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Form</title>
  <style>
    body {
        background: #f8f9fa;
    }
     label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
         h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 40px;
        }
        .header-text {
            text-align: center;
            font-size: 1.1em;
            color: #666;
            margin-bottom: 30px;
        }

        input[type="text"],
        input[type="email"],
        input[type="tel"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
         textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            min-height: 100px;
            resize: vertical;
        }
    .feedback-card {
        width: 100% ;
        background: #fff;
        border-radius: 12px;
        padding: 80px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
    }
    .feedback-card h2 {
        font-weight: bold;
        color: #09090aff;
        margin-bottom: 20px;
        text-align: center;
    }
    .form-label {
        font-weight: 600;
    }
    .btn-submit {
        width: 100%;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
        background-color: #964754ff;
        color: #fff;
    }
     .name-phone-row, .age-email-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
       .name-phone-row .form-group,
        .age-email-row .form-group {
            flex: 1;
            margin-bottom: 0;
        }
        .name-phone-row {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
        }
  </style>
</head>
<body>
  <div class="container  mt-5 mb-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="feedback-card">
          <h2>Feedback Form</h2>
           <div class="header-text">Thank you for shopping with us. Please take a few minutes to rate us so we can serve you better.</div>  
          <form action="code.php" method="post">
             <div class="name-phone-row">
                    <div class="form-group">
                        <label for="name">Name:</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone:</label>
                        <input type="tel" id="phone" name="phone">
                    </div>
                </div>
                 <div class="name-phone-row">
                    <div class="form-group">
                        <label for="name">Age:</label>
                        <input type="text" id="age" name="age" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Email:</label>
                        <input type="tel" id="phone" name="email">
                    </div>
                </div>
              <div class="form-group">
                    <label for="satisfaction">How satisfied were you with the product/service you received?</label>
                    <textarea id="satisfaction" name="satisfaction" required></textarea>
                </div>
               <div class="form-group">
                    <label for="expectations">Did the product/service meet your expectations?</label>
                    <textarea id="expectations" name="expectations" required></textarea>
                </div>
            <div class="form-group">
                    <label for="recommend">How likely are you to recommend our product/service to others?</label>
                    <textarea id="recommend" name="recommend" required></textarea>
                </div>

            <button type="submit" name="submit_feedback" class="btn  btn-submit">Submit Feedback</button>
          </form>
        </div>
      </div>
    </div>
  </div>    
</body>
</html>

<?php
include_once "footer.php";
?>
