const fs = require('fs-extra');
const path = require('path');

class ComponentGenerator {
    constructor(componentName, options = {}) {
        this.options = {
            scss: false,
            ...options,
        }
        this.componentName = this.formatComponentName(componentName);
        this.componentPath = path.join(__dirname, `../../../Components/${this.componentName}`);
        this.generate();
    }

    generate() {
        if (this.componentExists()) {
            console.log(`Component ${this.componentName} already exists`);
            return;
        }
        console.log(`Generating component ${this.componentName}...`);
        console.log(`Component path: ${this.componentPath}`);
        fs.mkdirsSync(this.componentPath);
        if (this.options.scss) {
            this.generateScss();
        }
        this.generateTemplate();
        this.generateComponent();

        console.log(`Component ${this.componentName} generated`);
    }

    formatComponentName(componentName) {
        const words = componentName.split(/[^a-zA-Z0-9]/);
        const capitalizedWords = words.map(word => word.charAt(0).toUpperCase() + word.slice(1));
        return capitalizedWords.join('');
    }

    componentExists() {
        return fs.pathExistsSync(this.componentPath);
    }

    generateScss() {
        const scssPath = path.join(this.componentPath, `_${this.componentName}.export.scss`);
        const content = this.getFilledTemplate('stylesheet');
        fs.outputFileSync(scssPath, content);
    }

    generateTemplate() {
        const templatePath = path.join(this.componentPath, `${this.componentName}.template.php`);
        const content = this.getFilledTemplate('template');
        fs.outputFileSync(templatePath, content);
    }

    generateComponent() {
        const componentPath = path.join(this.componentPath, `${this.componentName}.php`);
        console.log(`Generating component file: ${componentPath}`);
        const content = this.getFilledTemplate('component');
        fs.outputFileSync(componentPath, content);
    }

    getFilledTemplate(name, data={}) {
        data = {
            componentName: this.componentName,
            ...data,
        }
        const content = path.resolve(__dirname, 'templates/' + name + '.txt');
        let template = fs.readFileSync(content, 'utf8');
        for (const key in data) {
            template = template.replace(new RegExp(`{${key}}`, 'g'), data[key]);
        }
        return template;
    }
}

module.exports = {
    ComponentGenerator
}
