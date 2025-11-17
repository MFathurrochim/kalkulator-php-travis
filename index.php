<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kalkulator PHP Sederhana</title>
<style>
body {
font-family: -apple-system, BlinkMacSystemFont, "Segoe UI",

Roboto, Helvetica, Arial, sans-serif;

display: flex;
justify-content: center;
align-items: center;
min-height: 100vh;
background-color: #f4f7f6;
margin: 0;
color: #333;
}
.container {
background-color: #ffffff;
padding: 2rem;
border-radius: 12px;
box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
width: 100%;
max-width: 400px;
}
h1 {
text-align: center;
color: #2c3e50;
margin-top: 0;
}
form {
display: flex;
flex-direction: column;
gap: 1rem;
}
.form-group {
display: flex;
flex-direction: column;
}
.form-group label {
margin-bottom: 0.5rem;
font-weight: 600;
}
.form-group input,
.form-group select {

padding: 0.75rem;
border: 1px solid #ddd;
border-radius: 8px;
font-size: 1rem;
}
button {
padding: 0.85rem;
background-color: #3498db;
color: white;
border: none;
