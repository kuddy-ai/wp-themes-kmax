# Security Policy

## 报告漏洞

如发现安全漏洞，请通过 [GitHub Security Advisories](https://github.com/kuddy-ai/wp-themes-kmax/security/advisories/new) 私密报告，不要在公开 Issue 中提交。

## 供应链安全

本项目采取以下供应链安全措施：

### 依赖管理

- 使用 pnpm 作为包管理器，禁止 npm/yarn
- 锁定 `pnpm-lock.yaml`，CI 使用 `--frozen-lockfile`
- 依赖包 `install`/`postinstall` 脚本默认禁止
- 新依赖需说明用途、维护情况、是否有 install 脚本

### GitHub Actions

- 第三方 Actions 固定到 commit SHA
- 最小权限原则（`permissions: read-all`）
- release/publish job 高权限隔离

### 密钥管理

- 不在仓库中提交 `.env`、私钥、token
- CI secrets 最小暴露
- 发布 token 使用 GitHub OIDC

## 依赖更新

- 依赖更新必须通过 PR 审查
- 自动合并前必须通过 CI 和安全扫描
- major 版本升级单独 review

## 应急响应

如发现恶意依赖安装：

1. 立即撤销所有 CI/CD secrets
2. 轮换受影响的 token：
   - npm token: https://www.npmjs.com/settings/tokens
   - PyPI token: https://pypi.org/manage/account/token/
   - GitHub PAT: https://github.com/settings/tokens
3. 检查最近的 commit 和 release
4. 通知相关维护者
5. 更新受影响的依赖
