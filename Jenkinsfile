pipeline {
    agent any

    stages {
        stage('Checkout') {
            steps {
                git url: 'https://github.com/username/repo-kamu.git'
            }
        }

        stage('Run PHP Program') {
            steps {
                bat 'php index.php'
            }
        }

        stage('Run Unit Tests') {
            steps {
                bat 'vendor\\bin\\phpunit --testdox'
            }
        }
    }
}
