
pipeline {
    agent any

    environment {
        KUBECONFIG = '/var/lib/jenkins/.kube/config'
    }

    parameters {
        booleanParam(
            name: 'SIMULATE_TEST_FAILURE',
            defaultValue: false,
            description: 'Enable only to demonstrate that failed tests block deployment'
        )
    }

    stages {
        stage('Checkout Tasty-Book') {
            steps {
                checkout scm
                sh 'ls -la'
            }
        }

        stage('UI Tests') {
            steps {
                sh '''
                    set -eu

                    echo "Starting temporary port-forward..."

                    kubectl port-forward service/tastybook-web 8081:80 \
                      >/tmp/tastybook-test-port-forward.log 2>&1 &
                    PF_PID=$!

                    trap 'kill "$PF_PID" 2>/dev/null || true' EXIT

                    echo "Waiting for application..."

                    READY=0
                    for i in $(seq 1 30); do
                        if curl -fsS http://127.0.0.1:8081/ >/dev/null; then
                            READY=1
                            break
                        fi
                        sleep 2
                    done

                    if [ "$READY" -ne 1 ]; then
                        echo "Application did not become ready."
                        cat /tmp/tastybook-test-port-forward.log
                        exit 1
                    fi

                    echo "Running Selenium test..."
                    /opt/tastybook-test-venv/bin/python tests/jenkins_selenium_test.py

                    echo "Running Playwright test..."
                    /opt/tastybook-test-venv/bin/python tests/jenkins_playwright_test.py

                    echo "Running Pylenium test..."
                    /opt/tastybook-test-venv/bin/python -m pytest -v tests/jenkins_pylenium_test.py

                    echo "Running controlled pipeline failure test..."
                    /opt/tastybook-test-venv/bin/python -m pytest -v tests/test_pipeline_gate.py

                    echo "All UI tests passed."
                '''
            }
        }

        stage('Build Application Image') {
            steps {
                sh 'docker build -t tastybook-web:latest .'
            }
        }

        stage('Load Image into Minikube') {
            steps {
                sh 'sudo -n /usr/local/sbin/jenkins-minikube-load'
            }
        }

        stage('Update Database Secret') {
            steps {
                withCredentials([
                    string(credentialsId: 'tastybook-db-password',
                           variable: 'DB_PASSWORD'),
                    string(credentialsId: 'tastybook-db-root-password',
                           variable: 'DB_ROOT_PASSWORD')
                ]) {
                    sh '''
                        set +x
                        kubectl create secret generic tastybook-db-secret \
                          --from-literal=DB_PASSWORD="$DB_PASSWORD" \
                          --from-literal=DB_ROOT_PASSWORD="$DB_ROOT_PASSWORD" \
                          --dry-run=client -o yaml |
                          kubectl apply -f -
                    '''
                }
            }
        }

        stage('Deploy to Kubernetes') {
            steps {
                sh '''
                    kubectl apply -f k8s/tastybook.yaml
                    kubectl rollout status deployment/tastybook-db --timeout=180s
                    kubectl rollout status deployment/tastybook-web --timeout=180s
                '''
            }
        }

        stage('Verify Deployment') {
            steps {
                sh '''
                    kubectl get pods
                    kubectl get services

                    kubectl port-forward service/tastybook-web 18080:80 >/tmp/tastybook-port-forward.log 2>&1 &
                    PF_PID=$!
                    trap 'kill "$PF_PID" 2>/dev/null || true' EXIT

                    for i in $(seq 1 15); do
                        if curl -fsS http://127.0.0.1:18080/ >/dev/null; then
                            echo "Application HTTP check passed."
                            exit 0
                        fi
                        sleep 2
                    done

                    cat /tmp/tastybook-port-forward.log
                    echo "Application HTTP check failed."
                    exit 1
                '''
            }
        }
    }

    post {
        success {
            echo 'Tasty-Book Kubernetes deployment completed.'
        }
        failure {
            echo 'Pipeline failed. Check the Jenkins Console Output.'
        }
    }
}
