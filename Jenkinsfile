pipeline {
  agent any
  stages {
    stage('Checkout') {
      steps {
        echo 'Checkout stage running'
        checkout scm
      }
    }
    stage('Build') {
      steps {
        echo 'Build stage running'
        sh 'docker-compose -f docker-compose.yml build'
      }
    }
    stage('Up') {
      steps {
        echo 'Up stage running'
        sh 'docker-compose -f docker-compose.yml up -d'
      }
    }
    stage('Smoke Test') {
      steps {
        echo 'Smoke Test stage running'
        // Wait a few seconds for services to be healthy; adjust as needed
        sh 'sleep 5 || true'
        // simple check hitting index page
        sh 'curl -sS -f http://localhost:8080/index.php || (echo "Smoke test failed" && exit 1)'
      }
    }
    stage('TearDown') {
      steps {
        echo 'TearDown stage running'
        sh 'docker-compose -f docker-compose.yml down'
      }
    }
  }
  post {
    always {
      echo 'Pipeline finished'
    }
  }
}
