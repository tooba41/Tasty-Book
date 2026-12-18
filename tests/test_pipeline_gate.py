import os

def test_pipeline_failure_gate():
    simulate_failure = os.getenv("SIMULATE_TEST_FAILURE", "false").lower() == "true"
    assert not simulate_failure, (
        "Controlled failure: Jenkins must block deployment when a test fails."
    )
