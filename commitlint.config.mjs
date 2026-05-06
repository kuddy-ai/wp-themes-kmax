export default {
  extends: ['@commitlint/config-conventional'],
  rules: {
    // 允许中文摘要
    'subject-case': [
      2,
      'always',
      ['lower-case', 'upper-case', 'camel-case', 'pascal-case', 'sentence-case']
    ],
    // 提交类型
    'type-enum': [
      2,
      'always',
      ['feat', 'fix', 'perf', 'docs', 'refactor', 'test', 'chore', 'style', 'ci', 'revert']
    ],
    // 作用域可选
    'scope-empty': [1, 'never'],
  },
};