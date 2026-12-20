import Alpine from 'alpinejs';

Alpine.data('quiz', () => ({
    answers: {},

    select(questionIndex, optionIndex) {
        this.answers[questionIndex] = optionIndex;
    },

    isSelected(questionIndex, optionIndex) {
        return this.answers[questionIndex] === optionIndex;
    },

    answerValues(questionCount) {
        const values = [];

        for (let index = 0; index < questionCount; index += 1) {
            values.push(this.answers[index] ?? '');
        }

        return values;
    },
}));
