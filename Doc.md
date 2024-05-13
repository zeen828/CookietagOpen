# 專案GCP環境部署

## **Description [描述]**
GCP上發佈laradock。更新日期2024/05/13

## **Teaching & Examples [教學&範例]**

# CentOS 7 安裝 Docker
```bash
# 切換到root
sudo su

# 更新yum套件工具
sudo yum update -y

# 檢查是否安裝了Docker
ps -ef |grep docker

# 擴充yum套件
sudo yum install -y yum-utils

# 添加yum安裝倉庫
sudo yum-config-manager --add-repo https://download.docker.com/linux/centos/docker-ce.repo

# 安裝Docker
sudo yum install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin

# 啟動Docker服務
sudo systemctl start docker
sudo systemctl enable docker

# 查看Docker版本
docker -v
# Docker version 24.0.7, build afdd53b
sudo docker version
```

# CentOS 7 安裝 Docker Compose
```bash
# 下載執行檔
sudo curl -L "https://github.com/docker/compose/releases/download/1.27.4/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose

# 設定權限
sudo chmod +x /usr/local/bin/docker-compose

# 建立軟連結
sudo ln -s /usr/local/bin/docker-compose /usr/bin/docker-compose

# 查看Docker Compose版本
docker-compose -v
# docker-compose version 1.27.4, build 40524192
```

# Git安裝
```bash
sudo yum install -y git
git --version
```

# 安裝Laradock
```bash
# 從 GitHub 上將 Laradock 下載下來
git clone https://github.com/Laradock/laradock.git Laradock

cd Laradock

# 複製範本 env-example 檔作為設定檔
cp .env.example .env

# 2024-05-13建立加密貨幣專案設定
PHP_VERSION=8.2

MYSQL_VERSION=8.0
# 這個port可能被佔用，所以調整成別的
MYSQL_PORT=33066

# 使用 docker-compose 啟動 Laradock
sudo systemctl start docker
docker-compose up -d nginx mysql redis workspace phpmyadmin
# PS:如果無法正常啟動，上次是遇到docker-compose版本問題安裝到1.23
# 另外開PHP版本
docker-compose exec workspace bash
docker-compose exec workspace-74 bash
docker-compose exec workspace-82 bash

# 重開OS後要先執行
sudo service docker start
```

### docker指令
```bash
# 查容器
docker ps -a
docker exec -it <Container ID> bash
docker exec -it 59df4c9852a0 bash
```

### docker-compose指令
```bash
# 停止容器運作
docker-compose stop
# 停止容器運作外加上移除容器
docker-compose down
# 重啟Nginx服務
docker-compose restart nginx
# 重啟Redis服務
docker-compose restart redis
# 查看Nginx紀錄
docker-compose logs nginx
# 查看Nginx即時紀錄
docker-compose logs -f nginx
# 進入jenkins容器(工作區/var/jenkins_home/workspace)
docker-compose exec jenkins bash
# 進入workspace容器
docker-compose exec workspace bash
# 查容器
docker-compose ps
```

### phpMyAdmin
http://34.18.26.112:8081/

# 機器要連接docker內的mysql
```bash
docker ps
# 0e87995f164f laradock_mysql 0.0.0.0:3306->3306/tcp, :::3306->3306/tcp, 33060/
mysql -u root -h 0.0.0.0 -proot
mysql -u default -h 0.0.0.0 -psecret
# laradock內建帳號
```

## 專案安裝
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
docker-compose exec workspace bash
```