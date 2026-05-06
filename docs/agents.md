# AI Agents 开发指南

本文档定义了 AI Agent 在本项目中的协作规范和开发流程。

## Worktree 测试覆盖度开发流程

用于并行开发多个测试覆盖分支，每个分支独立处理未覆盖的代码行。

### 流程概述

```
main → worktree checkout → 分析覆盖率 → 创建独立分支 → 开发测试 → PR → 合并回 main
```

### 具体步骤

1. **创建 worktree**
   ```bash
   # 从 main 分支创建新的 worktree
   git worktree add .claude/worktrees/coverage-<issue-id> main
   ```

2. **分析覆盖率**
   ```bash
   # 运行覆盖率测试，生成报告
   docker compose -f dev/docker-compose.yml run --rm -T tools bash -c "cd /app && vendor/bin/phpunit --coverage-html coverage/"
   
   # 查看未覆盖的行
   # 打开 coverage/index.html 或查看覆盖率输出
   ```

3. **创建独立分支**
   ```bash
   # 在 worktree 目录中创建新分支
   cd .claude/worktrees/coverage-<issue-id>
   git checkout -b test/issue-<N>-<desc>
   ```

4. **开发测试代码**
   - 针对未覆盖的代码行编写测试
   - 分支命名：`test/issue-N-desc`（N 为 Issue 编号）
   - 每个 worktree/分支只处理一个覆盖区域

5. **提交并创建 PR**
   ```bash
   git add .
   git commit -m "test(scope): 为 <模块名> 添加测试覆盖"
   git push origin test/issue-<N>-<desc>
   gh pr create --title "test(issue-N): <描述>" --body "..."
   ```

6. **合并后清理**
   ```bash
   # PR 合并后，清理 worktree
   git worktree remove .claude/worktrees/coverage-<issue-id>
   # 删除本地分支
   git branch -d test/issue-<N>-<desc>
   ```

### Worktree 管理命令

```bash
# 查看所有 worktree
git worktree list

# 创建新的 worktree（基于 main）
git worktree add <path> main

# 创建新的 worktree（基于现有分支）
git worktree add <path> <branch-name>

# 移除 worktree
git worktree remove <path>

# 清理已删除分支的 worktree
git worktree prune
```

### 开发规范

- **分支命名**：`test/issue-N-desc`（测试覆盖分支）
- **Worktree 目录**：`.claude/worktrees/`（已在 `.gitignore` 中排除）
- **单分支单任务**：每个 worktree/分支只处理一个覆盖区域，避免冲突
- **基准分支**：所有测试覆盖分支基于 `main` 创建
- **合并目标**：直接合并到 `main`（快速发布）

### 注意事项

- worktree 目录会自动被 git 忽略，不会提交到仓库
- 多个 worktree 可以并行工作，互不干扰
- 每个 worktree 有独立的分支，合并后自动清理
- worktree 内的改动不会影响主工作目录

## Agent 行为规范

### 禁止操作

- 禁止直接推送到 `main` 分支
- 禁止强制推送（`--force`）到任何分支
- 禁止删除远程分支（除非明确授权）
- 禁止修改 `.github/workflows/` 中的 CI 配置（除非相关 Issue）

### 必须操作

- 每次改动必须关联 Issue
- 提交前运行代码检查（`pnpm run lint` / `phpcs`）
- PR 描述必须包含测试计划
- 合并前等待 CI 通过

### 沟通规范

- 遇到不确定的操作时，先询问用户
- 报告进度时，简洁明了（一句话）
- 完成任务后，总结关键变更点