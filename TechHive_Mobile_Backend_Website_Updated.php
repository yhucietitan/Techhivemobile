<?php
$db = new SQLite3('applications.db');
$db->exec("CREATE TABLE IF NOT EXISTS applications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT,
    email TEXT,
    phone TEXT,
    experience TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)");

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['full_name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $experience = htmlspecialchars($_POST['experience']);

    $stmt = $db->prepare("INSERT INTO applications (full_name, email, phone, experience) 
                          VALUES (:name, :email, :phone, :experience)");
    $stmt->bindValue(':name', $name, SQLITE3_TEXT);
    $stmt->bindValue(':email', $email, SQLITE3_TEXT);
    $stmt->bindValue(':phone', $phone, SQLITE3_TEXT);
    $stmt->bindValue(':experience', $experience, SQLITE3_TEXT);
    $stmt->execute();

    $to = "techhive.mobile@mail.com";
    $subject = "New Job Application - TechHive Mobile";
    $body = "New application received:\n\nName: $name\nEmail: $email\nPhone: $phone\nExperience: $experience";
    @mail($to, $subject, $body);

    $message = "Application submitted successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TechHive Mobile | Mailing & Delivery</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Inter',sans-serif;}
body{background:#f4f6f9;color:#1f2a44;}

/* Header */
header{
background:#0d1b2a;
padding:15px 8%;
position:fixed;
width:100%;
top:0;
z-index:1000;
}
nav{display:flex;justify-content:space-between;align-items:center;}
.logo{
display:flex;
align-items:center;
color:white;
font-weight:700;
font-size:20px;
}
.logo svg{
margin-right:10px;
}

/* Navigation */
nav a{
color:white;
margin-left:20px;
text-decoration:none;
font-weight:500;
transition:0.3s;
}
nav a:hover{color:#ffc300;}

/* Sections */
section{padding:100px 8%;}

/* Hero Section with Background Graphic */
.hero{
height:100vh;
background:linear-gradient(rgba(13,27,42,0.8),rgba(13,27,42,0.8)),
url('https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1600&q=80');
background-size:cover;
background-position:center;
color:white;
display:flex;
align-items:center;
}

.hero h1{font-size:48px;margin-bottom:20px;}
.hero p{font-size:18px;margin-bottom:30px;max-width:600px;}

.btn{
background:#ffc300;
color:#0d1b2a;
padding:14px 32px;
border-radius:30px;
text-decoration:none;
font-weight:600;
display:inline-block;
transition:0.3s;
}
.btn:hover{background:white;}

/* Cards */
.card{
background:white;
padding:25px;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,0.05);
margin-bottom:20px;
transition:0.3s;
}
.card:hover{transform:translateY(-5px);}

/* Forms */
form input,form textarea{
width:100%;
padding:12px;
margin:10px 0;
border-radius:8px;
border:1px solid #ccc;
}
form button{
background:#0d1b2a;
color:white;
padding:12px 25px;
border:none;
border-radius:25px;
cursor:pointer;
transition:0.3s;
}
form button:hover{background:#1b263b;}

footer{
background:#0d1b2a;
color:white;
padding:40px 8%;
text-align:center;
}

/* Responsive */
@media(max-width:768px){
.hero h1{font-size:32px;}
nav a{margin-left:10px;font-size:14px;}
}
</style>
</head>

<body>

<header>
<nav>
<div class="logo">
<!-- Simple SVG Logo Graphic -->
<svg width="32" height="32" viewBox="0 0 24 24" fill="#ffc300">
<path d="M3 3h18v4H3zM3 10h18v4H3zM3 17h18v4H3z"/>
</svg>
TechHive Mobile
</div>
<div>
<a href="#about">About</a>
<a href="#services">Services</a>
<a href="#careers">Careers</a>
<a href="#contact">Contact</a>
</div>
</nav>
</header>

<section class="hero">
<div>
<h1>Professional Mailing & Delivery Support</h1>
<p>Structured gadget packaging and logistics coordination across the United States.</p>
<a href="#careers" class="btn">Apply Today</a>
</div>
</section>

<section id="about">
<h2>About TechHive Mobile</h2>
<p>TechHive Mobile provides secure gadget mailing and structured delivery coordination services nationwide. 
We ensure proper packaging, quality control, and logistics tracking to maintain operational excellence.</p>
</section>

<section id="services">
<h2>Our Services</h2>
<div class="card">Gadget Packaging & Inspection</div>
<div class="card">Order Processing & Labeling</div>
<div class="card">Delivery Coordination</div>
<div class="card">Logistics Assistance</div>
</section>

<section id="careers">
<h2>Careers – Mailing & Delivery Support</h2>
<p><strong>Earn up to $500 per week</strong></p>

<?php if($message): ?>
<p style="color:green;"><?php echo $message; ?></p>
<?php endif; ?>

<form method="POST">
<input type="text" name="full_name" placeholder="Full Name" required>
<input type="email" name="email" placeholder="Email Address" required>
<input type="tel" name="phone" placeholder="Phone Number" required>
<textarea name="experience" placeholder="Brief Experience Summary"></textarea>
<button type="submit">Submit Application</button>
</form>
</section>

<section id="contact">
<h2>Contact Us</h2>
<p>Email: techhive.mobile@mail.com</p>
<p>Phone: +1 (800) 555-0123</p>
<p>Address: 123 Business Ave, Suite 200, New York, NY, USA</p>
</section>

<footer>
<p>© 2026 TechHive Mobile. All Rights Reserved.</p>
</footer>

</body>
</html>
