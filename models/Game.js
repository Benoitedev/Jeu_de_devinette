export default class Game {
    constructor(min, max) {
        this.min = min;
        this.max = max;
        this.reset();
    }

    reset() {
        this.nombreMystere = Math.floor(Math.random() * (this.max - this.min + 1)) + this.min;
        this.essais = 0;
    }

    verifier(valeur) {
        this.essais++;
        if (valeur === this.nombreMystere) {
            return "correct";
        } else if (valeur < this.nombreMystere) {
            return "petit";
        } else {
            return "grand";
        }
    }
}