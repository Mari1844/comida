<?php
session_start();

// Verificar si el usuario está autenticado
if (!isset($_SESSION['id_usuario'])) {
    header("Location: bdcomidaa/login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <link rel="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
  <title>Ñam Ñam - Amor a primera mordida</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
 
</head>
<body>

<!----chat bot----->
      <link href="https://cdn.jsdelivr.net/npm/@n8n/chat/dist/style.css" rel="stylesheet" />
<script type="module">
	import { createChat } from 'https://cdn.jsdelivr.net/npm/@n8n/chat/dist/chat.bundle.es.js';

	createChat({
		webhookUrl: 'https://vaaaaaaaal.app.n8n.cloud/webhook/18bf9f93-7e71-430f-a434-83174cc8ff95/chat'
	})
</script>
<!----chat bot----->

  <div class="sidebar">
    <h1>Ñam Ñam</h1>
    <p>amor a primera mordida</p>
     <!-----barra lateral----->
    <ul class="nav-links">
      <li onclick="showSection('inicio')"><a>Inicio</a></li>
      <li onclick="showSection('veganos')"><a>Veganos</a></li> 
      <li onclick="showSection('no-veganos')"><a>No Veganos</a></li>
      <li onclick="showSection('calculadoras')"><a>Calculadoras</a></li>
      <li> <a href="bdcomidaa/sugerencias.html">Sugerencias</a></li>
      <li> <a href="bdcomidaa/perfil_usuario.php">👤 Mi Perfil</a></li>
      
    <!-----t. aqui----->

    </ul>
    <br>
      <a href="bdcomidaa/logout.php" class="btn btn-login">Cerrar sesión</a>
    <div class="logo">

      <img src="iimg/logo.jpg" alt="Logo Ñam Ñam">
    </div>
  </div>

  <div class="main-content">

    <section id="inicio" class="active">
      <div class="hero">
        <img src="iimg/img principio.jpg" alt="Comida deliciosa">
        <br>
        
      </div>
    </section>


    <section id="veganos" class="vegan">
      <h1 class="section-title">VEGANOS</h1>
      <div class="carousel-placeholder">
        <section>
      <img src="iimg/veg1.jpg">
      <img src="iimg/veg2.jpg">
      <img src="iimg/veg3.jpg">
      <img src="iimg/veg4.jpg">
    </section>
    <br>
    <br>
      </div>
      <div class="cards">
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>BENEFICIOS</h3></div> <!---tarjeta-->
            <div class="card-back"><p>Comer saludable mejora tu energía, fortalece el sistema inmunológico y ayuda a prevenir enfermedades. Además, favorece la concentración, el buen ánimo y mantiene el cuerpo en equilibrio.</p>
            <img src="https://via.placeholder.com/100/1e7e34/FFFFFF?text=" alt=""></div>
          </div>
        </div>
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>TIPS</h3></div>  <!---tarjeta-->
            <div class="card-back"><p>Comer vegano es fácil y sabroso si eliges proteínas vegetales como lentejas, garbanzos, tofu y quinoa. También puedes disfrutar frutas, verduras, cereales integrales, frutos secos y semillas.</p>
            <img src="https://via.placeholder.com/100/1e7e34/FFFFFF?text=" alt=""></div>
          </div>
        </div>
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>¿QUE DEBE CONTENER TU COMIDA?</h3></div>  <!---tarjeta-->
            <div class="card-back"><p>1. Legumbres: lentejas, garbanzos, fríjoles, arvejas.<br>2. Derivados de soya: tofu, tempeh, edamame. Papas, batatas, yuca, plátano.<br> 3.Aceite de oliva, de linaza o de sésamo.</p>
              <img src="https://via.placeholder.com/100/FFA500/FFFFFF?text=" alt=""></div>
          </div>
        </div>
      </div>
      <div class="importante">
        <img src="iimg/veg6.jpg" alt="Comida vegana">
        <div class="importante-text">
          <h3>¿Por qué es importante?</h3>
          <p>Una buena alimentación es fundamental para mantener el cuerpo y la mente en equilibrio. Proporciona los nutrientes necesarios para tener energía, fortalecer el sistema inmunológico y prevenir enfermedades. Además, influye en el estado de ánimo, la concentración y el rendimiento diario. Comer bien no solo mejora la salud física, sino que también promueve el bienestar emocional y mental, ayudando a llevar una vida más plena y activa.</p>
        </div>
      </div>
    </section>

    <section id="no-veganos" class="no-vegan">
      <h1 class="section-title">NO VEGANOS</h1>
      <div class="carousel-placeholder">
        <section>
      <img src="iimg/noveg1.jpg">
      <img src="iimg/noveg2.jpg">
      <img src="iimg/noveg3.jpg">
      <img src="iimg/nove4.jpg">
        </section>
        <br>
        <br>
      </div>
      <div class="cards">
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>BENEFICIOS</h3></div>
            <div class="card-back"><p>Comer saludable, incluso sin ser vegano, aporta grandes beneficios: mejora la digestión, fortalece el sistema inmunológico, ayuda a mantener un peso adecuado y reduce el riesgo de enfermedades crónicas. Incluir carnes magras, lácteos bajos en grasa, frutas, verduras y cereales integrales te brinda energía y bienestar.</p>
              <img src="https://via.placeholder.com/100/FFD700/000000?text=" alt=""></div>
          </div>
        </div>
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>TIPS</h3></div>
            <div class="card-back"><p>Para mantener una alimentación saludable, es clave elegir alimentos frescos y variados. Incluye frutas, verduras, proteínas de calidad como carnes magras, huevos y legumbres, además de cereales integrales y grasas buenas como el aguacate o el aceite de oliva. Evita los ultraprocesados, controla las porciones y mantente bien hidratado.</p>
              <img src="https://via.placeholder.com/100/9b59b6/FFFFFF?text=" alt=""></div>
          </div>
        </div>
        <div class="card">
          <div class="card-inner">
            <div class="card-front"><h3>¿QUE DEBE CONTENER TU COMIDA?</h3></div>
            <div class="card-back"><p>1. Carnes magras: pollo, pavo, pescado, res sin grasa.<br> 2.Lácteos bajos en grasa: leche, yogur, quesos. <br>3. Verduras variadas, crudas y cocidas. <br>4. Aceite de oliva, de canola o de sésamo.</p>
              <img src="https://via.placeholder.com/100/2ecc71/FFFFFF?text=" alt=""></div>
          </div>
        </div>
      </div>
      <div class="importante">
        <img src="iimg/noveg5.jpg" alt="Comida no vegana">
        <div class="importante-text">
          <h3>¿Por qué es importante?</h3>
          <p>Mantener una alimentación equilibrada es clave para cuidar tanto la salud física como mental. Una dieta adecuada ayuda a prevenir diversos problemas de salud, aporta energía para las actividades diarias, refuerza las defensas del cuerpo y contribuye al desarrollo óptimo. Además, influye positivamente en el estado emocional, la concentración y el rendimiento general. </p>
        </div>
      </div>
    </section>
     <!---aca acaba vegano y no veganos-->

    <section id="calculadoras">
      <h2 style="text-align:center; margin:30px 0; color:var(--verde-oscuro);">CALCULADORAS</h2>
      <div class="calculadoras">
        <div class="agua-calculadora">
          <h3 style="color:var(--verde-oscuro);">Calculadora de Agua</h3>
          <input type="number" id="peso" placeholder="Tu peso (kg)" min="30" max="200" style="width:100%; margin:10px 0; padding:12px; border-radius:8px; border:1px solid #ccc;">
          <select id="actividad" style="width:100%; margin:10px 0; padding:12px; border-radius:8px; border:1px solid #ccc;">
            <option value="1.2">Sedentario</option>
            <option value="1.375">Ligero</option>
            <option value="1.55">Moderado</option>
            <option value="1.725">Activo</option>
            <option value="1.9">Muy activo</option>
          </select>
          <button class="btn" onclick="calcularAgua()">Calcular</button>
          <div class="imagen-rotativa" id="imagenAgua"></div>
        </div>

        <div class="tabla-calorias">
          <h3 style="color:var(--verde-oscuro);">Tabla de Calorías</h3>
          <table>
            <thead>
              <tr><th>Alimento</th><th>Calorías (por 100g)</th></tr>
            </thead>
            <tbody>
              <tr><td>Arroz</td><td>130</td></tr>
              <tr><td>Pan</td><td>265</td></tr>
              <tr><td>Pollo</td><td>165</td></tr>
              <tr><td>Carne</td><td>250</td></tr>
              <tr><td>Vegetales</td><td>25</td></tr>
              <tr><td>Frutas</td><td>60</td></tr>
              <tr><td>Lácteos</td><td>50-150</td></tr>
            </tbody>
          </table>

          <h4 style="margin-top:20px; color:var(--verde-oscuro);">Calculadora de Calorías</h4>
          <div class="calculadora-celular">
            <div class="calc-display" id="display">0</div>
            <button class="calc-btn operator" onclick="clearDisplay()">C</button>
            <button class="calc-btn operator" onclick="appendToDisplay('/')">/</button>
            <button class="calc-btn operator" onclick="appendToDisplay('*')">*</button>
            <button class="calc-btn operator" onclick="appendToDisplay('-')">-</button>
            <button class="calc-btn" onclick="appendToDisplay('7')">7</button>
            <button class="calc-btn" onclick="appendToDisplay('8')">8</button>
            <button class="calc-btn" onclick="appendToDisplay('9')">9</button>
            <button class="calc-btn operator" onclick="appendToDisplay('+')">+</button>
            <button class="calc-btn" onclick="appendToDisplay('4')">4</button>
            <button class="calc-btn" onclick="appendToDisplay('5')">5</button>
            <button class="calc-btn" onclick="appendToDisplay('6')">6</button>
            <button class="calc-btn" style="visibility:hidden;"></button>
            <button class="calc-btn" onclick="appendToDisplay('1')">1</button>
            <button class="calc-btn" onclick="appendToDisplay('2')">2</button>
            <button class="calc-btn" onclick="appendToDisplay('3')">3</button>
            <button class="calc-btn" style="visibility:hidden;"></button>
            <button class="calc-btn" onclick="appendToDisplay('0')">0</button>
            <button class="calc-btn" onclick="appendToDisplay('.')">.</button>
            <button class="calc-btn equals" onclick="calculate()">=</button>
          </div>
          <div class="resultado-calorias" id="mensajeCalorias">Ingresa tus calorías</div>
        </div>
      </div>
    </section>

  </div>

  <script>
    function showSection(id) {
      document.querySelectorAll('section').forEach(sec => sec.classList.remove('active'));
      document.getElementById(id).classList.add('active');
    }

    function showForm() {
      showSection('formulario');
    }

    function confirmarInicio() {
      const email = document.getElementById('email').value;
      if (!email || !document.getElementById('password').value) {
        alert("Por favor, completa todos los campos.");
        return;
      }
      alert("¡Sección iniciada correctamente!");
      // Aquí podrías redirigir o guardar sesión
    }

    const imagenesAgua = [
      "iimg/agua2.jpg",
      "iimg/agua3.jpg",
      "iimg/agua4.jpg",     
      "iimg/agua5.jpg",
      "iimg/agua6.jpg"
    ];
    let imgIndex = 0;

    function calcularAgua() {
      const peso = parseFloat(document.getElementById('peso').value);
      const actividad = parseFloat(document.getElementById('actividad').value);
      if (!peso || peso <= 0) {
        alert("Ingresa un peso válido");
        return;
      }
      const litros = ((peso * 0.033) * actividad).toFixed(2);
      document.getElementById('imagenAgua').innerHTML = `
        <img src="${imagenesAgua[imgIndex]}" alt="Agua">
        <p style="margin-top:15px; font-weight:bold; color:#1e7e34;">¡Debes beber ${litros} L de agua al día!</p>
      `;
      imgIndex = (imgIndex + 1) % imagenesAgua.length;
    }

    // Calculadora
    let currentInput = '0';
    const display = document.getElementById('display');

    function updateDisplay() {
      display.innerText = currentInput; //actualiza la pantalla con el nuevo número u operación.-->
    }

    function appendToDisplay(value) {
      if (currentInput === '0' && value !== '.') {
        currentInput = value;
      } else {
        currentInput += value;
      }
      updateDisplay();
    }

    function clearDisplay() {
      currentInput = '0';
      updateDisplay();
    }

    function calculate() {
      try {
        const expr = currentInput.replace(/[^-()\d/*+.]/g, '');
        const result = Function('"use strict"; return (' + expr + ')')();
        currentInput = String(result);
        updateDisplay();

        const cal = parseFloat(result);
        let mensaje = "";
        if (isNaN(cal)) {
          mensaje = "Ingresa una operación válida";
        } else if (cal < 1200) {
          mensaje = "⚠️ Te faltan calorías";
        } else if (cal <= 2500) {
          mensaje = "✅ Estás en un rango saludable";
        } else {
          mensaje = "⚠️ Podrías reducir calorías";
        }
        document.getElementById('mensajeCalorias').innerText = mensaje;
      } catch (e) {
        currentInput = 'Error';
        updateDisplay();
        document.getElementById('mensajeCalorias').innerText = "Error en la operación";
      }
    }
  </script> 

  
</body>
</html>