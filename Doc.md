# OpenAi Admin

## 核心算體
Laravel 10
Laravel-Admin 1.*
openai-php/laravel

## Laradock 安裝
<details>
<summary>安裝紀錄</summary>
<pre><code>

```bash
# 拉專案
git clone https://gitlab.com/cookietag-backend-openai/openai-admin.git crypto-openai-1
# 查看線上版本
git branch -r
# 切換開發分支
git checkout -b dev origin/dev
# 查看是否切換版本
git branch
# 建立設定擋
cp .env
# 目錄權限
sudo chown cookietag:google-sudoers -R ../crypto-openai-1/
# 專案資源目錄權限
sudo chmod -R 775 storage

# 機器運作
docker-compose exec workspace-82 bash
```