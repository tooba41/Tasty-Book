data "aws_vpc" "default" {
  default = true
}

resource "aws_security_group" "tastybook_sg" {
  name        = "tastybook-terraform-sg"
  description = "Security group managed by Terraform"
  vpc_id      = data.aws_vpc.default.id

  ingress {
    description = "HTTP application"
    from_port   = 8081
    to_port     = 8081
    protocol    = "tcp"
    cidr_blocks = ["34.239.246.178/32"]
  }

  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }

  tags = {
    Name    = "TastyBook-Terraform-SG"
    Project = "TastyBook"
  }
}
