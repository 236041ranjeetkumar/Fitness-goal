


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Workout.lol</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="./css/site-theme.css" rel="stylesheet" />

  <!-- Custom Styles -->
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .navbar {
      background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-brand {
      font-size: 1.8rem;
      font-weight: bold;
      color: #fff !important;
      transition: 0.3s ease;
    }

    .navbar-brand:hover {
      color: #e0f7fa !important;
    }

    .nav-link {
      color: #fff !important;
      font-weight: 500;
      position: relative;
      transition: 0.3s ease;
    }

    .nav-link::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 0%;
      height: 2px;
      background-color: #fff;
      transition: 0.4s ease;
    }

    .nav-link:hover::after {
      width: 80%;
    }

    .nav-link:hover {
      color: #e0f7fa !important;
    }

    .hero {
      background: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.4)),
        url('./img/index6.jpg') center/cover no-repeat;
      color: white;
      text-align: center;
      padding: 100px 20px;
    }

    .carousel-inner img {
      height: 400px;
      object-fit: cover;
      cursor: pointer;
      transition: 0.4s ease;
    }

    .carousel-inner img:hover {
      transform: scale(1.01);
      opacity: 0.95;
    }

    .modal-content img {
      border-radius: 16px;
    }

    footer {
      background-color: #f8f9fa;
      text-align: center;
      padding: 20px 0;
      margin-top: 50px;
      border-top: 1px solid #ddd;
    }

    #chat-icon {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007bff;
      color: white;
      border-radius: 50%;
      width: 60px;
      height: 60px;
      font-size: 30px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 4px 8px rgba(0,0,0,0.2);
      z-index: 1050;
      user-select: none;
    }

    #chat-section {
      position: fixed;
      bottom: 90px;
      right: 20px;
      width: 320px;
      max-width: 90vw;
      height: 400px;
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.3);
      display: none;
      flex-direction: column;
      z-index: 1060;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    #chat-section header {
      font-weight: bold;
      font-size: 1.1rem;
      padding: 10px 15px;
      background-color: #007bff;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    #chat-section header button {
      background: transparent;
      border: none;
      font-size: 1.2rem;
      cursor: pointer;
      color: white;
    }

    #chat-messages {
      flex-grow: 1;
      padding: 10px 15px;
      overflow-y: auto;
      border-top: 1px solid #ddd;
      border-bottom: 1px solid #ddd;
      background-color: #f9f9f9;
    }

    #chat-messages .message {
      margin-bottom: 10px;
      padding: 8px 12px;
      border-radius: 15px;
      max-width: 80%;
      word-wrap: break-word;
    }

    #chat-messages .message.user {
      background-color: #1ee2ec;
      color: white;
      align-self: flex-end;
    }

    #chat-messages .message.bot {
      background-color: #e1e1e1;
      color: #333;
      align-self: flex-start;
    }

    #chat-section form {
      display: flex;
      gap: 10px;
      padding: 10px 15px;
    }

    #chat-section input[type="text"] {
      flex-grow: 1;
      padding: 8px 10px;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    #chat-section button.send-btn {
      background-color: #007bff;
      border: none;
      color: white;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1rem;
      transition: background-color 0.3s ease;
    }

    #chat-section button.send-btn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>



   <!-- Navbar -->
   <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">FITNESS GOAL</a>
      <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item"><a class="nav-link" href="./Fitness_Goals.php">Fitness-Goals</a></li>
          <li class="nav-item"><a class="nav-link" href="./BMI.php">BMI</a></li>
          <li class="nav-item"><a class="nav-link" href="./Dite_plan.php">Diet-Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="./Blog_Tips.php">Blog</a></li>
          <li class="nav-item"><a class="nav-link" href="./contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="./about.php">About</a></li>
          <li class="nav-item"><a class="nav-link" href="./course.php">Course</a></li>
          <li class="nav-item"><a class="nav-link" href="./Progress_Tracker.php">Progress-Tracker</a></li>
          <li class="nav-item"><a class="nav-link" href="./Workout_Plans.php">Workout-Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="./logout.php">Logout</a></li>

        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero">
    <div class="container">
      <h1 class="display-4 fw-bold">Your Fitness Journey Starts Here</h1>
      <p class="lead">Achieve your fitness goals with customized workouts and expert guidance.</p>
      <a href="#" class="btn btn-primary btn-lg mt-3">Get Started</a>
    </div>
  </section>

  <!-- Carousel Section -->
  <section class="py-5 bg-white">
    <div class="container">
      <h2 class="text-center mb-4">Our Fitness Journey</h2>
      <div id="fitnessCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner rounded-4 shadow-lg">
          <div class="carousel-item active">
            <img src="./img/index4.webp" class="d-block w-100" alt="Workout 1" data-bs-toggle="modal" data-bs-target="#imgModal1" />
          </div>
          <div class="carousel-item">
            <img src="./img/index5.jpg" class="d-block w-100" alt="Workout 2" data-bs-toggle="modal" data-bs-target="#imgModal2" />
          </div>
          <div class="carousel-item">
            <img src="./img/INDEX3.jpg" class="d-block w-100" alt="Workout 3" data-bs-toggle="modal" data-bs-target="#imgModal3" />
          </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#fitnessCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#fitnessCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    </div>
  </section>
  <div id="chat-icon" title="Chat with us">
    💬
  </div>

  <div id="chat-section" role="region" aria-live="polite" aria-label="Chat section">
    <header>
      <span>Chat with us</span>
      <button id="chat-close-btn" aria-label="Close chat section">&times;</button>
    </header>
    <div id="chat-messages" aria-live="polite" aria-atomic="false"></div>
    <form id="chat-form">
      <input type="text" id="chat-input" placeholder="Type your message..." aria-label="Chat message input" required />
      <button type="submit" class="send-btn">Send</button>
    </form>
  </div>

  <?php
  include "footer.php"
  ?>

  <!-- Modals -->
  <div class="modal fade" id="imgModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-transparent border-0">
        <img src="./img/INDEX1.webp" class="img-fluid" alt="Popup Image 1">
      </div>
    </div>
  </div>

  <div class="modal fade" id="imgModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-transparent border-0">
        <img src="./img/INDEX2.jpg" class="img-fluid" alt="Popup Image 2">
      </div>
    </div>
  </div>

  <div class="modal fade" id="imgModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <div class="modal-content bg-transparent border-0">
        <img src="./img/INDEX3.jpg" class="img-fluid" alt="Popup Image 3">
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  
  <script>
    const chatIcon = document.getElementById('chat-icon');
    const chatPopup = document.getElementById('chat-section'); 
    const chatCloseBtn = document.getElementById('chat-close-btn');
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const chatMessages = document.getElementById('chat-messages');

    const botResponses = {
  "hi": "Hello! How can I help you today?",
  "hello": "Hi there! What can I do for you?",
  "how are you?": "I'm a bot, but I'm doing great! How about you?",
  "what is your name?": "I'm your friendly fitness assistant bot.",
  "help": "Sure! Ask me anything about fitness, workouts, or diet plans.",
  "bye": "Goodbye! Have a great day!",
  // General Fitness
  "what are the benefits of regular exercise?": "Exercise improves heart health, builds strength, boosts mood, and helps manage weight.",
  "how often should I work out each week?": "Aim for 150 minutes of moderate activity or 75 minutes of vigorous activity per week.",
  "what's the difference between aerobic and anaerobic exercises?": "Aerobic uses oxygen and improves endurance; anaerobic is high-intensity and builds muscle.",
  "how can I stay motivated to exercise?": "Set goals, track progress, find a buddy, and keep workouts fun.",
  "is it better to work out in the morning or evening?": "Both have benefits. Choose what fits your schedule and energy levels.",

  // Cardio Training
  "what are some effective cardio exercises?": "Running, swimming, cycling, jumping rope, and brisk walking.",
  "how can I improve my running endurance?": "Increase distance gradually, use intervals, and rest well.",
  "is high-intensity interval training effective?": "Yes, HIIT burns fat fast and boosts cardiovascular health.",
  "how often should I do cardio?": "3-5 days per week is ideal depending on intensity.",
  "can I do cardio every day?": "Light cardio daily is fine, but rest when needed.",

  // Strength Training
  "what is strength training?": "Exercise that improves muscle strength using weights or resistance.",
  "how often should I strength train?": "At least 2 times a week for all major muscle groups.",
  "difference between free weights and machines?": "Free weights require balance; machines guide your movement.",
  "how many sets and reps should I do?": "2-3 sets of 8-12 reps for general fitness.",
  "should I lift heavy or light weights?": "Heavy builds strength; light improves endurance.",

  // Nutrition
  "what should I eat before a workout?": "A mix of carbs and protein 1-3 hours before.",
  "what are good post-workout meals?": "Protein and carbs to recover muscles and refuel.",
  "how important is hydration?": "Very important! Drink before, during, and after exercise.",
  "can I lose weight through diet only?": "Yes, but combining with exercise is best.",
  "are supplements necessary?": "Not always. Whole foods work for most people.",

  // Flexibility & Recovery
  "why is stretching important?": "It improves flexibility, reduces injury risk, and aids recovery.",
  "when should I stretch?": "Do dynamic stretching before and static after workouts.",
  "how can I prevent soreness?": "Warm-up, cool-down, stay hydrated, and progress slowly.",
  "what are recovery methods?": "Rest, sleep, hydration, proper nutrition, and stretching.",
  "can I work out with sore muscles?": "Yes, but keep it light and listen to your body.",
  

  // Mental Health 
  "how does exercise help mental health?": "It reduces stress, anxiety, and depression while boosting mood.",
  "how to stay consistent?": "Make a schedule, set goals, track progress, and stay positive.",
  "how to break a workout plateau?": "Change up your routine, increase intensity, or rest.",
  "what to do if I lose motivation?": "Remind yourself of your goals, try new workouts, or get support.",
  "does exercise improve sleep?": "Yes, it enhances sleep quality and reduces insomnia.",

  // Age-based Fitness
  "is strength training safe for teens?": "Yes, with supervision and proper form.",
  "how can older adults benefit from exercise?": "It improves strength, balance, and heart health.",
  "what exercises are good for kids?": "Fun activities like swimming, biking, and team sports.",
  "how often should seniors exercise?": "150 minutes per week, plus balance and strength training.",
  "is prenatal fitness safe?": "With doctor approval, gentle exercise like walking and yoga is safe.",

  // Default fallback
  "default": "Sorry, I didn't understand that. Can you please rephrase?",
  "fitness ka kya matlab hai?": "Fitness ka matlab hai shariirik aur maansik roop se swasth rehna.",
  "rozana exercise karne se kya fayda hota hai?": "Rozana exercise se stamina badhta hai, weight control mein rehta hai aur stress kam hota hai.",
  "workout se pehle warm-up kyun zaroori hai?": "Warm-up se muscles ready hote hain aur injury ka risk kam hota hai.",
  "cardio aur strength training mein kya farak hai?": "Cardio se heart health improve hoti hai, jabki strength training se muscles strong bante hain.",
  "weight loss ke liye best exercise kaunsi hai?": "HIIT, running, aur swimming weight loss ke liye effective exercises hain.",
  "workout ke baad kya khana chahiye?": "Protein-rich food jaise eggs, chicken ya protein shake lena chahiye.",
  "weight gain ke liye kya diet honi chahiye?": "High-calorie aur protein-rich diet lena chahiye, jaise nuts, dairy, aur lean meats.",
  "protein supplements lena safe hai?": "Haan, lekin certified products ka use karein aur recommended dosage follow karein.",
  "fasting workout ke liye sahi hai ya nahi?": "Fasting workout sabke liye nahi hota; apne body type aur goals ke hisaab se decide karein.",
  "hydration ka fitness mein kya role hai?": "Proper hydration se performance improve hoti hai aur fatigue kam hota hai.",
  "gym jaane se pehle kya taiyari karni chahiye?": "Proper gym attire pehnein, water bottle le jaayein aur workout plan ready rakhein.",
  "beginners ke liye kaunsa workout routine sahi hai?": "Full-body workouts 3-4 times a week se start karein.",
  "gym mein konsi cheezein avoid karni chahiye?": "Overtraining, improper form aur inadequate rest avoid karein.",
  "personal trainer lena zaroori hai kya?": "Agar aap beginner hain to trainer se guidance lena beneficial ho sakta hai.",
  "gym ke baad soreness normal hai?": "Haan, lekin excessive pain ho to rest lein aur doctor se consult karein.",
  "yoga aur gym dono ek saath kar sakte hain?": "Haan, yoga flexibility badhata hai aur gym strength.",
  "stretching kab karni chahiye?": "Workout ke baad stretching se recovery mein madad milti hai.",
  "kya yoga se weight loss hota hai?": "Haan, regular yoga se weight loss aur mental peace dono milte hain.",
  "dynamic aur static stretching mein kya difference hai?": "Dynamic stretching warm-up ke liye hoti hai, static stretching cool-down ke liye.",
  "kya stretching se injury prevent hoti hai?": "Haan, proper stretching se muscles flexible hote hain aur injury risk kam hota hai.",
  "default": "Sorry, mujhe samajh nahi aaya. Kripya phir se poochhein."
};

    function appendMessage(message, sender) {
      const messageElem = document.createElement('div');
      messageElem.classList.add('message', sender);
      messageElem.textContent = message;
      chatMessages.appendChild(messageElem);
      chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    function levenshteinDistance(a, b) {
      const matrix = [];

      for (let i = 0; i <= b.length; i++) {
        matrix[i] = [i];
      }

      for (let j = 0; j <= a.length; j++) {
        matrix[0][j] = j;
      }

      for (let i = 1; i <= b.length; i++) {
        for (let j = 1; j <= a.length; j++) {
          if (b.charAt(i - 1) === a.charAt(j - 1)) {
            matrix[i][j] = matrix[i - 1][j - 1];
          } else {
            matrix[i][j] = Math.min(
              matrix[i - 1][j - 1] + 1, 
              matrix[i][j - 1] + 1,     
              matrix[i - 1][j] + 1      
            );
          }
        }
      }

      return matrix[b.length][a.length];
    }

    function getBotResponse(userMessage) {
      const msg = userMessage.toLowerCase().trim();

      // If exact match, return immediately
      if (botResponses[msg]) {
        return botResponses[msg];
      }

      // Otherwise, find closest match using Levenshtein distance
      let closestMatch = null;
      let minDistance = Infinity;
      for (const question in botResponses) {
        if (question === "default") continue;
        const distance = levenshteinDistance(msg, question);
        if (distance < minDistance) {
          minDistance = distance;
          closestMatch = question;
        }
      }

      // Define a threshold for acceptable distance (e.g., 3)
      const threshold = 3;
      if (minDistance <= threshold) {
        return botResponses[closestMatch];
      }

      // If no close match, return default response
      return botResponses["default"];
    }

    chatIcon.addEventListener('click', () => {
      if (chatPopup.style.display === 'flex') {
        chatPopup.style.display = 'none';
      } else {
        chatPopup.style.display = 'flex';
        chatInput.focus();
      }
    });

    chatCloseBtn.addEventListener('click', () => {
      chatPopup.style.display = 'none';
    });

    chatForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const message = chatInput.value.trim();
      if (message) {
        appendMessage(message, 'user');
        const botReply = getBotResponse(message);
        setTimeout(() => {
          appendMessage(botReply, 'bot');
        }, 500); 
        chatInput.value = '';
        chatInput.focus();
      }
    });
  </script>
</body>
</html>
