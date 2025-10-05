@Library('hello') _

pipeline {
    agent { label "vm-ubuntu" }

    stages {
stage('Greeting'){
    steps {
        hello()   // ✅ works because vars/hello.groovy has call()
    }
}

stage('Test') {
            steps {
                echo "Testing the Code"
            }
        }

        stage("Push To Docker Hub") {
            steps {
                echo "Pushing to Docker Hub"
            }
        }

        
    }
}
