 function getPlage(level) {
     switch (level) {
         case 0:
             return [0, 99];
         case 1:
             return [0, 199];
         case 2:
             return [0, 299];
         case 3:
             return [0, 399];
         case 4:
             return [0, 499];
         case 5:
             return [0, 599];
         case 6:
             return [0, 699];
         case 7:
             return [0, 799];
         case 8:
             return [0, 899];
         case 9:
             return [0, 999];
         case 10:
             return [0, 1099];
         default:
             return [0, 99];
     }
 }

 function startGame(level = 0) {
     const [min, max] = getPlage(level);
     const secretNumber = Math.floor(Math.random() * (max - min + 1)) + min;
     let essais = 0;

     const message = document.getElementById("message");
     const guessInput = document.getElementById("guess");
     const validerBtn = document.getElementById("valider");
     const rejouerBtn = document.getElementById("rejouer");
     const levelInfo = document.getElementById("levelInfo");

     levelInfo.textContent = `Level ${level} — Devine un nombre entre ${min} et ${max}`;

     validerBtn.onclick = function() {
         const valeur = Number(guessInput.value);
         essais++;


         if (valeur === secretNumber) {
             msg.textContent = `Félicitation ! le nombre exact est ${valeur} . Trouvé en ${essais} essais !`;
             validerBtn.disabled = true;
             rejouerBtn.style.display = "inline-block";
         } else if (valeur > secretNumber) {
             msg.textContent = "Le nombre choisi est supérieur au nombre exact, essaie encore.";

         } else {
             msg.textContent = " Le nombre choisi est inférieur au nombre exact, essaie encore.";
         }
     };

     rejouerBtn.onclick = function() {
         startGame(level); // relance le même niveau
     };
 }