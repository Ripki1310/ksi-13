pipeline {
    agent any

    tools {
        php 'php-latest'
    }

    stages {
        stage('Checkout') {
            steps {
                git branch: 'main',
                    url: 'https://github.com/username/repo-php-kamu.git'
            }
        }

        stage('Run PHP Program') {
            steps {
                script {
                    bat 'php index.php'
                }
            }
        }
    }
}
