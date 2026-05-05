import js from "@eslint/js";

export default [
    js.configs.recommended,
    {
        files: ["src/assets/js/**/*.js"],
        languageOptions: {
            ecmaVersion: 2021,
            sourceType: "script",
            globals: {
                // WordPress 全局变量
                jQuery: "readonly",
                $: "readonly",
                wp: "readonly",
                ajaxurl: "readonly",
                // 浏览器全局变量
                window: "readonly",
                document: "readonly",
                console: "readonly",
                localStorage: "readonly",
                fetch: "readonly",
                setTimeout: "readonly",
                clearTimeout: "readonly",
                setInterval: "readonly",
                clearInterval: "readonly",
                navigator: "readonly",
                location: "readonly",
                history: "readonly",
                alert: "readonly",
                confirm: "readonly",
                prompt: "readonly",
            },
        },
        rules: {
            // 允许未使用的变量（WordPress 风格）
            "no-unused-vars": ["warn", { argsIgnorePattern: "^_", caughtErrorsIgnorePattern: "^_" }],
            // 允许 console.log（开发调试用）
            "no-console": "off",
            // 允许函数声明后使用（WordPress 依赖 jQuery ready）
            "no-use-before-define": ["error", { functions: false }],
            // 建议使用 === 但不强制
            "eqeqeq": "warn",
        },
    },
    {
        ignores: ["node_modules/**", "vendor/**", "dist/**", "tests/**"],
    },
];