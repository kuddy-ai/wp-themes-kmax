# 贡献指南

感谢你对 KMAX WordPress 主题项目的关注！

## 分支模型

本项目采用灵活的发布策略，支持快速发布和批量发布两种模式。

### 快速发布

适用于小功能、紧急修复，完成后立即发布：

```
feat/issue-40 ──────────────────→ main（自动发布）
```

**流程：**
1. 从 `main` 创建功能分支 `feat/issue-N-desc`
2. 开发完成后创建 PR，目标分支 `main`
3. PR 合并后自动发布

### 批量发布

适用于有明确版本计划的发布，多个功能一次性发布：

```
feat/issue-41 ──→ release/26.06 ──┐
feat/issue-42 ──→ release/26.06 ──┼──→ main（一次性发布）
feat/issue-43 ──→ release/26.06 ──┘
```

**流程：**
1. 创建版本分支 `release/YY.MM`（如 `release/26.06`）
2. 各功能分支完成后创建 PR，目标分支 `release/YY.MM`
3. 版本分支集完成后创建 PR，目标分支 `main`
4. 合并到 `main` 后自动发布
5. 发布后删除版本分支

### 分支命名规范

| 分支类型 | 命名格式 | 示例 |
|---------|---------|------|
| 功能分支 | `feat/issue-N-desc` | `feat/issue-40-unit-tests` |
| 修复分支 | `fix/issue-N-desc` | `fix/issue-41-xss-vuln` |
| 版本分支 | `release/YY.MM` | `release/26.06` |

## 提交规范

提交信息遵循 [Conventional Commits](https://www.conventionalcommits.org/)：

```
type(scope): 中文摘要
```

**类型：**
- `feat` — 新增功能
- `fix` — 修复缺陷
- `perf` — 性能优化
- `docs` — 文档修改
- `refactor` — 代码重构
- `test` — 测试相关
- `chore` — 构建/配置/依赖

**示例：**
```
feat(security): 添加 nonce 验证防止 CSRF 攻击
fix(phpcs): 修复 WordPress 编码标准核心问题
docs: 更新分支模型文档
```

## Pull Request 规范

1. PR 标题遵循 Conventional Commits 格式
2. PR 正文必须使用中文，包含：
   - 变更摘要
   - 验证方式
   - 关联 Issue（使用 `Closes #N` 或 `Fixes #N`）
3. 确保 CI 检查通过后再请求合并

## 代码规范

### PHP

- 遵循 WordPress 编码标准（通过 PHPCS 检查）
- 每个文件必须包含完整的文件头注释块

### JavaScript

- 遵循 ESLint 规范（配置文件 `eslint.config.mjs`）

### 依赖管理

- Node.js 依赖使用 **pnpm**（禁止 npm/yarn）

## 开发环境

```bash
# 启动本地 WordPress 环境
docker compose -f dev/docker-compose.yml up -d

# 访问站点
http://127.0.0.1:8088/

# 访问后台
http://127.0.0.1:8088/wp-admin/
```

## 发布机制

本项目使用 [release-please](https://github.com/googleapis/release-please) 自动化发布：

- 基于 conventional commits 自动生成 CHANGELOG
- 自动计算版本号：
  - `feat` → minor++
  - `fix` → patch++
  - breaking change → major++
- PR 合并到 `main` 后自动触发发布流程